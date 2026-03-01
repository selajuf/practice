document.addEventListener('DOMContentLoaded', () => {
    const hamburger = document.getElementById('hamburger');
    const navLinks = document.getElementById('nav-links');

    if (hamburger && navLinks) {
        hamburger.addEventListener('click', () => {
            navLinks.classList.toggle('active');
        });
    }

    const commentForm = document.getElementById('comment-form');
    if (commentForm) {
        commentForm.addEventListener('submit', async (e) => {
            e.preventDefault();

            const formData = new FormData(commentForm);
            const submitBtn = commentForm.querySelector('button');
            submitBtn.disabled = true;

            try {
                const response = await fetch('/api/add_comment.php', {
                    method: 'POST',
                    body: formData
                });
                const result = await response.json();

                if (result.success) {
                    const commentsList = document.getElementById('comments-list');
                    const newComment = document.createElement('div');
                    newComment.className = 'comment';
                    newComment.innerHTML = `
                        <div class="comment-meta">
                            <strong>${escapeHtml(result.data.name)}</strong> 
                            - ${result.data.created_at}
                            <button class="like-btn" data-type="comment" data-id="${result.data.id}">Лайк <span>0</span></button>
                        </div>
                        <p>${escapeHtml(result.data.body)}</p>
                    `;
                    commentsList.prepend(newComment);
                    commentForm.reset();
                    initLikes();
                } else {
                    alert('Ошибка: ' + result.message);
                }
            } catch (err) {
                console.error(err);
                alert('Ошибка отправки.');
            } finally {
                submitBtn.disabled = false;
            }
        });
    }

    initLikes();
});

function initLikes() {
    document.querySelectorAll('.like-btn').forEach(btn => {
        btn.removeEventListener('click', handleLike);
        btn.addEventListener('click', handleLike);
    });
}

async function handleLike(e) {
    const btn = e.currentTarget;
    const type = btn.dataset.type;
    const id = btn.dataset.id;
    const span = btn.querySelector('span');

    try {
        const formData = new FormData();
        formData.append('type', type);
        formData.append('id', id);

        const response = await fetch('/api/like.php', {
            method: 'POST',
            body: formData
        });

        const result = await response.json();

        if (result.success) {
            span.textContent = result.likes_count;
        } else {
            alert(result.message || 'Ошибка. Вы должны быть авторизованы.');
        }
    } catch (err) {
        console.error(err);
    }
}

function escapeHtml(unsafe) {
    return unsafe
        .replace(/&/g, "&amp;")
        .replace(/</g, "&lt;")
        .replace(/>/g, "&gt;")
        .replace(/"/g, "&quot;")
        .replace(/'/g, "&#039;");
}
