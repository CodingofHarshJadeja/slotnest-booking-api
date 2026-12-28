// Show / hide button on every password box
const eye =
    '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/></svg>';

document.querySelectorAll('input[type="password"]').forEach((input) => {
    const wrap = document.createElement("span");
    wrap.className = "pw";
    input.before(wrap);

    const button = document.createElement("button");
    button.type = "button";
    button.className = "eye";
    button.innerHTML = eye;
    button.setAttribute("aria-label", "Show password");
    wrap.append(input, button);

    button.addEventListener("click", () => {
        const show = input.type === "password";
        input.type = show ? "text" : "password";
        button.classList.toggle("on", show);
        button.setAttribute(
            "aria-label",
            show ? "Hide password" : "Show password",
        );
    });
});

// SweetAlert in place of the browser confirm box
document.querySelectorAll("form[data-confirm]").forEach((form) => {
    form.addEventListener("submit", async (event) => {
        event.preventDefault();

        if (!window.Swal) {
            if (window.confirm(form.dataset.confirm)) form.submit();
            return;
        }

        const result = await Swal.fire({
            title: form.dataset.confirm,
            icon: "warning",
            showCancelButton: true,
            confirmButtonText: "Yes, do it",
            cancelButtonText: "No",
            confirmButtonColor: "#3b1f4e",
        });

        if (result.isConfirmed) form.submit();
    });
});

function showStatus(message) {
    if (!window.Swal) return window.alert(message);

    Swal.fire({
        title: message,
        icon: "success",
        confirmButtonColor: "#3b1f4e",
    });
}
