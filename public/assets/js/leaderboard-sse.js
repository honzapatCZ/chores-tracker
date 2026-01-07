document.addEventListener('DOMContentLoaded', function () {
    const tableBody = document.querySelector('#leaderboardTable tbody');
    const connectionStatus = document.getElementById('connectionStatus');

    // Connect to SSE stream
    const evtSource = new EventSource('/sse');

    evtSource.onopen = function () {
        console.log("SSE Connection established");
        if (connectionStatus) {
            connectionStatus.classList.remove('bg-light', 'text-primary');
            connectionStatus.classList.add('bg-success', 'text-white');
            connectionStatus.innerHTML = '<span class="spinner-grow spinner-grow-sm me-1" role="status" aria-hidden="true"></span> Online';
        }
    };

    evtSource.onerror = function (err) {
        console.error("SSE Connection failed", err);
        if (connectionStatus) {
            connectionStatus.classList.remove('bg-success', 'text-white');
            connectionStatus.classList.add('bg-secondary', 'text-white');
            connectionStatus.innerHTML = '<i class="bi bi-wifi-off me-1"></i> Odpojeno';
        }
    };

    // Handle leaderboard updates
    evtSource.addEventListener('leaderboard_update', function (event) {
        const users = JSON.parse(event.data);
        updateTable(users);
    });

    function updateTable(users) {
        // Clear table using a transition requires more complex logic, 
        // for simplicity we rebuild the body. To keep DOM state we could diff, 
        // but rebuilding is fine for this scale.

        let html = '';
        users.forEach((user, index) => {
            const rank = index + 1;
            let rankHtml = '';

            if (rank === 1) {
                rankHtml = '<i class="bi bi-trophy-fill text-warning fs-4"></i>';
            } else if (rank === 2) {
                rankHtml = '<i class="bi bi-trophy-fill text-secondary fs-4"></i>';
            } else if (rank === 3) {
                rankHtml = '<i class="bi bi-trophy-fill text-danger fs-4"></i>';
            } else {
                rankHtml = `<span class="badge bg-light text-dark border rounded-pill" style="width: 25px; height: 25px; line-height: 20px;">${rank}</span>`;
            }

            // Handle profile image path - assume uploads function logic is replicated or path is full
            /*from
            
                                <div class="avatar-container avatar-md bg-primary bg-opacity-10 text-primary me-3 shadow-sm border border-light-subtle">
                                    {% if user.profile_image %}
                                        <img src="{{ uploads(user.profile_image) }}" class="object-fit-cover w-100 h-100" alt="{{ user.username }}">
                                    {% else %}
                                        <span class="fw-bold">{{ user.username|first|upper }}</span>
                                    {% endif %}
                                </div>
             */
            // In JS we assume the path needs prefixing if not absolute.
            const profileImg = user.profile_image
                ? `/uploads/${user.profile_image}`
                : null;

            const imgHtml = profileImg
                ? `<img src="${profileImg}" class="object-fit-cover w-100 h-100" alt="${user.username}">`
                : `<div class="fw-bold">${user.username[0].toUpperCase()}</div>`;

            html += `
                <tr class="leaderboard-row row-update" data-user-id="${user.id}">
                    <td class="text-center">${rankHtml}</td>
                    <td>
                        <div class="avatar-container avatar-md bg-primary bg-opacity-10 text-primary me-3 shadow-sm border border-light-subtle">
                            ${imgHtml}
                        </div>
                        <span class="fw-bold">${user.username}</span>
                    </td>
                    <td class="text-end pe-4">
                        <span class="badge bg-primary rounded-pill fs-6 points-badge">${user.points}</span>
                    </td>
                </tr>
            `;
        });

        tableBody.innerHTML = html;
    }
});
