// RawShop Client Utilities — inline validation + AJAX form handling.
document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('.alert-dismissible:not(.alert-danger)').forEach((alertEl) => {
        setTimeout(() => {
            if (window.bootstrap && bootstrap.Alert) bootstrap.Alert.getOrCreateInstance(alertEl).close();
        }, 5000);
    });

    const fieldHints = [
        [/name|recipient|full name/i, ['name', 'customer_name']],
        [/email/i, ['email', 'customer_email']],
        [/phone|contact/i, ['phone', 'customer_phone']],
        [/address/i, ['address', 'shipping_address']],
        [/description/i, ['description']],
        [/price|amount/i, ['price']],
        [/stock|quantity/i, ['stock', 'quantity']],
        [/image|photo|file/i, ['image']],
        [/password confirmation|confirm password/i, ['password_confirm', 'confirm_password']],
        [/current password/i, ['current_password']],
        [/new password|password must/i, ['password', 'new_password']],
        [/password/i, ['password']],
    ];

    function clearFieldErrors(form) {
        form.querySelectorAll('.js-field-error').forEach(el => el.remove());
        form.querySelectorAll('.is-invalid').forEach(el => el.classList.remove('is-invalid'));
        form.querySelectorAll('[aria-invalid="true"]').forEach(el => el.removeAttribute('aria-invalid'));
    }

    function showFieldError(form, message) {
        let target = null;
        for (const [pattern, names] of fieldHints) {
            if (!pattern.test(message)) continue;
            for (const name of names) {
                target = form.querySelector(`[name="${name}"]`);
                if (target) break;
            }
            if (target) break;
        }
        if (!target) return;
        target.classList.add('is-invalid');
        target.setAttribute('aria-invalid', 'true');
        const feedback = document.createElement('div');
        feedback.className = 'invalid-feedback d-block js-field-error';
        feedback.textContent = message;
        target.insertAdjacentElement('afterend', feedback);
    }

    function identifyReplacementForm(doc, currentForm) {
        const currentType = currentForm.querySelector('[name="form_type"]')?.value;
        const candidates = [...doc.querySelectorAll('form[data-ajax-form]')];
        if (currentType) {
            const exact = candidates.find(f => f.querySelector('[name="form_type"]')?.value === currentType);
            if (exact) return exact;
        }
        const currentNames = [...currentForm.elements].filter(e => e.name).map(e => e.name).sort().join('|');
        return candidates.find(f => [...f.elements].filter(e => e.name).map(e => e.name).sort().join('|') === currentNames) || candidates[0] || null;
    }

    document.addEventListener('input', event => {
        const field = event.target;
        if (!field.form?.matches('[data-ajax-form]')) return;
        field.classList.remove('is-invalid');
        field.removeAttribute('aria-invalid');
        const next = field.nextElementSibling;
        if (next?.classList.contains('js-field-error')) next.remove();
    });

    document.addEventListener('submit', async event => {
        const form = event.target;
        if (!(form instanceof HTMLFormElement) || !form.matches('[data-ajax-form]')) return;
        event.preventDefault();
        clearFieldErrors(form);

        // Native browser validation gives immediate field-level feedback.
        if (!form.checkValidity()) {
            form.classList.add('was-validated');
            [...form.elements].forEach(field => {
                if (typeof field.checkValidity === 'function' && !field.checkValidity()) {
                    field.classList.add('is-invalid');
                    field.setAttribute('aria-invalid', 'true');
                    const feedback = document.createElement('div');
                    feedback.className = 'invalid-feedback d-block js-field-error';
                    feedback.textContent = field.validationMessage || 'Please check this field.';
                    field.insertAdjacentElement('afterend', feedback);
                }
            });
            form.querySelector('.is-invalid')?.focus();
            return;
        }

        const submitter = event.submitter;
        const submitButton = submitter || form.querySelector('[type="submit"]');
        const originalText = submitButton?.innerHTML;
        if (submitButton) {
            submitButton.disabled = true;
            submitButton.dataset.originalText = originalText || '';
            submitButton.innerHTML = 'Please wait…';
        }

        try {
            const response = await fetch(form.action || window.location.href, {
                method: (form.method || 'POST').toUpperCase(),
                body: new FormData(form),
                credentials: 'same-origin',
                headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'text/html' },
                redirect: 'follow'
            });

            if (response.redirected) {
                window.location.assign(response.url);
                return;
            }

            const html = await response.text();
            const parsed = new DOMParser().parseFromString(html, 'text/html');
            const replacement = identifyReplacementForm(parsed, form);

            if (!response.ok || !replacement) {
                const message = document.createElement('div');
                message.className = 'alert alert-danger';
                message.textContent = response.status === 403
                    ? 'Your security token expired. Refresh the page and try again.'
                    : 'We could not process this request. Please check your connection and try again.';
                form.prepend(message);
                return;
            }

            // Preserve the user's selected file when the browser permits it; file inputs cannot be restored from HTML.
            const oldFileInputs = [...form.querySelectorAll('input[type="file"]')];
            const newForm = document.importNode(replacement, true);
            const newFileInputs = [...newForm.querySelectorAll('input[type="file"]')];
            oldFileInputs.forEach((oldInput, i) => {
                if (newFileInputs[i] && oldInput.files?.length) {
                    newFileInputs[i].replaceWith(oldInput);
                }
            });

            const cardBody = replacement.closest('.card-body');
            const summary = cardBody?.querySelector('.alert-danger') || parsed.querySelector('.alert-danger');
            form.replaceWith(newForm);

            if (summary) {
                const copiedSummary = document.importNode(summary, true);
                newForm.prepend(copiedSummary);
                const messages = [...copiedSummary.querySelectorAll('li')].map(li => li.textContent.trim()).filter(Boolean);
                messages.forEach(msg => showFieldError(newForm, msg));
                const firstInvalid = newForm.querySelector('.is-invalid');
                firstInvalid?.focus({ preventScroll: false });
            } else {
                const success = document.createElement('div');
                success.className = 'alert alert-success';
                success.textContent = 'Your information was received. If the page has not changed, please check the result.';
                newForm.prepend(success);
            }
        } catch (error) {
            const message = document.createElement('div');
            message.className = 'alert alert-danger';
            message.textContent = 'Network error. Your entered information is still on this page; please try again.';
            form.prepend(message);
        } finally {
            if (submitButton && submitButton.isConnected) {
                submitButton.disabled = false;
                submitButton.innerHTML = submitButton.dataset.originalText || originalText || 'Submit';
            }
        }
    });
});
