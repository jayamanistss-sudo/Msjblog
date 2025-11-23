function AjaxCall(Baseurl, ApiEnd, RequestBody = {}, Method = "GET", callback) {
    console.log("API: ", Baseurl + ApiEnd);
    $.ajax({
        url: Baseurl + ApiEnd,
        method: Method,
        data: Method === 'GET' ? RequestBody : JSON.stringify(RequestBody),
        contentType: 'application/json',
        dataType: 'json',
        success: function (response) {
            callback(null, response);
        },
        error: function (xhr) {
            let errorMessage = "Something went wrong";
            if (xhr.responseJSON) {
                if (xhr.responseJSON.message) {
                    errorMessage = xhr.responseJSON.message;
                }
            }
            callback(errorMessage, null);
        }
    });
}
function showToast(message, type = 'success', Process = null) {
    const toastId = 'toast' + Date.now();

    const toastConfig = {
        success: { emoji: '🎉', class: 'animate-bounce' },
        danger: { emoji: '😢', class: 'animate-shake' },
        error: { emoji: '💔', class: 'animate-shake' },
        warning: { emoji: '⚠️', class: 'animate-pulse' },
        info: { emoji: 'ℹ️', class: '' },
        primary: { emoji: '📌', class: '' },
        secondary: { emoji: '📝', class: '' }
    };

    const config = toastConfig[type] || { emoji: '📢', class: '' };

    const toastHTML = `
        <div id="${toastId}" class="toast align-items-center text-bg-${type} border-0 mb-2 shadow-lg" role="alert" aria-live="assertive" aria-atomic="true" style="border-radius: 12px;">
            <div class="d-flex">
                <div class="toast-body">
                    <span class="toast-emoji ${config.class}" style="font-size: 1.5em; margin-right: 10px; display: inline-block;">${config.emoji}</span>
                    <span style="vertical-align: middle;">${message}</span>
                </div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
            </div>
        </div>`;

    $('#toastContainer').append(toastHTML);

    const toastEl = document.getElementById(toastId);
    const toastObj = new bootstrap.Toast(toastEl, { delay: 3000 });

    toastEl.addEventListener('hidden.bs.toast', () => {
        if (typeof Process === 'function') {
            Process();
        } else if (typeof Process === 'string' && $(Process)[0]) {
            $(Process)[0].reset();
        }
    });

    toastObj.show();
}

function setLoading(button, isLoading) {
    if (isLoading) {
        $(button).attr("disabled", true);
        $(button).html(`<span class="spinner-border spinner-border-sm"></span> Loading...`);
    } else {
        $(button).attr("disabled", false);
        $(button).html($(button).attr("data-label"));
    }
}
