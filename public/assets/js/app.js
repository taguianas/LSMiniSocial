const page = document.querySelector('[data-current-user-id]');
const currentUserId = page ? Number(page.dataset.currentUserId) : 0;

async function requestJson(url, options = {}) {
    const response = await fetch(url, {
        headers: {
            Accept: 'application/json',
            ...(options.body instanceof FormData ? {} : { 'Content-Type': 'application/json' }),
        },
        ...options,
    });

    const data = await response.json().catch(() => ({}));

    if (!response.ok) {
        throw new Error(data.error || 'Request failed');
    }

    return data;
}

document.querySelectorAll('[data-post-id]').forEach((post) => {
    const postId = post.dataset.postId;
    const likeButton = post.querySelector('[data-like-button]');
    const likeCount = post.querySelector('[data-like-count]');
    const commentCount = post.querySelector('[data-comment-count]');
    const loadComments = post.querySelector('[data-load-comments]');
    const commentList = post.querySelector('[data-comment-list]');
    const commentForm = post.querySelector('[data-comment-form]');
    let liked = post.dataset.liked === '1';

    likeButton?.addEventListener('click', async () => {
        const method = liked ? 'DELETE' : 'POST';
        const data = await requestJson(`/posts/${postId}/like`, { method });
        liked = data.liked;
        likeCount.textContent = data.likes_count;
        likeButton.textContent = liked ? likeButton.dataset.unlikeLabel : likeButton.dataset.likeLabel;
    });

    loadComments?.addEventListener('click', async () => {
        await renderComments(postId, commentList);
    });

    commentForm?.addEventListener('submit', async (event) => {
        event.preventDefault();
        const input = commentForm.querySelector('input[name="content"]');
        const content = input.value.trim();

        if (!content) {
            return;
        }

        const data = await requestJson(`/posts/${postId}/comments`, {
            method: 'POST',
            body: JSON.stringify({ content }),
        });

        input.value = '';
        commentCount.textContent = data.comments_count;
        await renderComments(postId, commentList);
    });

    post.querySelector('[data-delete-post-form]')?.addEventListener('submit', async (event) => {
        event.preventDefault();
        await requestJson(`/posts/${postId}`, { method: 'DELETE' });
        post.remove();
    });
});

async function renderComments(postId, container) {
    const data = await requestJson(`/posts/${postId}/comments`);
    container.innerHTML = '';

    data.comments.forEach((comment) => {
        const row = document.createElement('article');
        row.className = 'comment';
        row.innerHTML = `
            <div>
                <strong></strong>
                <p></p>
            </div>
        `;
        row.querySelector('strong').textContent = comment.username;
        row.querySelector('p').textContent = comment.content;

        if (Number(comment.user_id) === currentUserId) {
            const button = document.createElement('button');
            button.type = 'button';
            button.className = 'link-button danger';
            button.textContent = 'Delete';
            button.addEventListener('click', async () => {
                await requestJson(`/comments/${comment.id}`, { method: 'DELETE' });
                await renderComments(postId, container);
            });
            row.append(button);
        }

        container.append(row);
    });
}

const aiButton = document.querySelector('[data-ai-improve]');
const aiContent = document.querySelector('[data-ai-content]');
const aiSuggestion = document.querySelector('[data-ai-suggestion]');
const aiText = document.querySelector('[data-ai-text]');

aiButton?.addEventListener('click', async () => {
    const text = aiContent.value.trim();

    if (!text) {
        return;
    }

    aiButton.disabled = true;

    try {
        const data = await requestJson('/ai/improve', {
            method: 'POST',
            body: JSON.stringify({ text }),
        });
        aiText.textContent = data.improved;
        aiSuggestion.hidden = false;
    } finally {
        aiButton.disabled = false;
    }
});

document.querySelector('[data-ai-accept]')?.addEventListener('click', () => {
    aiContent.value = aiText.textContent;
    aiSuggestion.hidden = true;
});

document.querySelector('[data-ai-reject]')?.addEventListener('click', () => {
    aiSuggestion.hidden = true;
});

document.querySelector('[data-post-form]')?.addEventListener('submit', async (event) => {
    const form = event.currentTarget;
    const mode = form.dataset.apiMode;

    if (!mode) {
        return;
    }

    event.preventDefault();

    if (mode === 'create') {
        await requestJson('/posts', {
            method: 'POST',
            body: new FormData(form),
        });
    } else {
        await requestJson(`/posts/${form.dataset.postId}`, {
            method: 'PUT',
            body: JSON.stringify({
                content: form.querySelector('[name="content"]').value,
            }),
        });
    }

    window.location.href = '/home';
});

document.querySelector('[data-profile-picture-input]')?.addEventListener('change', (event) => {
    const [file] = event.currentTarget.files;
    const preview = document.querySelector('[data-profile-preview]');

    if (!file || !preview) {
        return;
    }

    preview.src = URL.createObjectURL(file);
});

document.querySelector('[data-post-image-input]')?.addEventListener('change', (event) => {
    const [file] = event.currentTarget.files;
    const preview = document.querySelector('[data-post-image-preview]');
    const wrap = document.querySelector('[data-post-image-preview-wrap]');

    if (!file || !preview || !wrap) {
        return;
    }

    preview.src = URL.createObjectURL(file);
    wrap.hidden = false;
});
