(function($) {
    'use strict';

    // Конфигурационные константы
    const CONFIG = {
        selectors: {
            form: '#subscribeForm',
            submitButton: '#subscribeForm button[type="submit"]',
            response: '#subscribeResponse',
            csrfToken: 'meta[name="csrf-token"]'
        },
        validation: {
            mail: {
                required: true,
                email: true
            },
            captcha: {
                required: true
            }
        },
        messages: {
            mail: {
                required: "Please enter email",
                email: "Invalid email format"
            },
            captcha: {
                required: "Please enter captcha"
            }
        },
        texts: {
            sending: 'Sending...',
            subscribe: 'Subscribe',
            defaultError: 'Submission failed. Try again later.'
        }
    };

    // Класс для управления формой подписки
    class SubscribeForm {
        constructor() {
            this.$form = $(CONFIG.selectors.form);
            this.$submitBtn = $(CONFIG.selectors.submitButton);
            this.$response = $(CONFIG.selectors.response);
            this.csrfToken = $(CONFIG.selectors.csrfToken).attr('content');

            this.initialize();
        }

        initialize() {
            this.setupValidation();
            this.bindEvents();
        }

        setupValidation() {
            this.$form.validate({
                rules: CONFIG.validation,
                messages: CONFIG.messages,
                errorPlacement: (error, element) => {
                    element.closest('.field_item').find('.label').append(error);
                }
            });
        }

        bindEvents() {
            this.$form.on('submit', (e) => this.handleSubmit(e));
        }

        handleSubmit(e) {
            e.preventDefault();

            if (!this.$form.valid()) return;

            this.disableForm();
            this.resetResponse();

            $.ajax({
                url: this.$form.attr('action'),
                type: 'POST',
                data: this.$form.serialize(),
                headers: {'X-CSRF-TOKEN': this.csrfToken},
                success: (data) => this.handleSuccess(data),
                error: (xhr) => this.handleError(xhr),
                complete: () => this.handleComplete()
            });
        }

        disableForm() {
            this.$submitBtn.prop('disabled', true)
                .text(CONFIG.texts.sending);
        }

        resetResponse() {
            this.$response.hide()
                .removeClass('success error')
                .text('');
        }

        handleSuccess(data) {
            this.$form[0].reset();
            this.showResponse(data.message, 'success');
            refreshCaptcha();
        }

        handleError(xhr) {
            if (xhr.status === 422 && xhr.responseJSON?.errors) {
                this.displayValidationErrors(xhr.responseJSON.errors);
            }

            const errorMessage = xhr.responseJSON?.message || CONFIG.texts.defaultError;
            this.showResponse(errorMessage, 'error');
            refreshCaptcha();
        }

        displayValidationErrors(errors) {
            this.$form.find('.error').remove();

            for (const field in errors) {
                const $input = this.$form.find(`[name="${field}"]`);
                const $label = $input.closest('.field_item').find('.label');
                $label.append(`<label class="error">${errors[field][0]}</label>`);
            }
        }

        showResponse(message, type) {
            this.$response.text(message)
                .addClass(type)
                .show();
        }

        handleComplete() {
            this.$submitBtn.prop('disabled', false)
                .text(CONFIG.texts.subscribe);
            refreshCaptcha();
        }
    }

    // Инициализация при загрузке документа
    $(document).ready(() => {
        new SubscribeForm();
    });
})(jQuery);
