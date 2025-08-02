(function ($) {
    'use strict';

    // Конфигурационные константы
    const CONFIG = {
        selectors: {
            csrfToken: 'meta[name="csrf-token"]',
            phoneInput: 'input[name="phone"]',
            contactForm: '#contactForm',
            contactFormModal: '#contactFormModal',
            submitButton: 'button[type="submit"]',
            modalForm: '#modal_form',
            thankModal: '#modal_thank',
            sendContact: '#send_contact'
        },
        inputMask: {
            mask: '+9{1,15}',
            placeholder: '',
            greedy: false,
            clearIncomplete: true
        },
        validation: {
            name: {
                required: true
            },
            phone: {
                required: true,
                phoneInternational: true
            },
            email: {
                required: true,
                emailStrict: true
            },
            message: {
                maxlength: 500
            },
            captcha: {
                required: true
            }
        },
        messages: {
            name: {
                required: "Please enter your name"
            },
            phone: {
                required: "Please enter phone number",
                phoneInternational: "Phone must start with + and contain digits"
            },
            email: {
                required: "Please enter email address",
                emailStrict: "Please enter a valid email (e.g., user@example.com)"
            },
            message: {
                maxlength: "Message cannot exceed 500 characters"
            },
            captcha: {
                required: "Please enter captcha"
            }
        }
    };

    // Инициализация модуля
    class SendForm {
        constructor() {
            this.csrfToken = $(CONFIG.selectors.csrfToken).attr('content');
            this.initializePhoneMask();
            this.addCustomValidationMethods();
            this.setupForms();
        }

        initializePhoneMask() {
            $(CONFIG.selectors.phoneInput).inputmask(CONFIG.inputMask);
        }

        addCustomValidationMethods() {
            $.validator.addMethod("lettersWithSpaces", val => /^[a-zA-Z\s]+$/.test(val));
            $.validator.addMethod("phoneInternational", val => /^\+\d{9,15}$/.test(val));
            $.validator.addMethod("emailStrict", val => /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/.test(val));
        }

        setupForms() {
            this.setupFormValidation(
                CONFIG.selectors.contactForm,
                `${CONFIG.selectors.contactForm} ${CONFIG.selectors.submitButton}`
            );

            this.setupFormValidation(
                CONFIG.selectors.contactFormModal,
                CONFIG.selectors.sendContact
            );
        }

        setupFormValidation(formSelector, submitButtonSelector) {
            $(formSelector).validate({
                rules: CONFIG.validation,
                messages: CONFIG.messages,
                errorPlacement: (error, element) => {
                    this.placeError(error, element);
                },
                submitHandler: (form) => {
                    this.handleFormSubmit(form, submitButtonSelector);
                }
            });
        }

        placeError(error, element) {
            element.closest('.field_item').find('.label').append(error);
        }

        handleFormSubmit(form, submitButtonSelector) {
            const $form = $(form);
            const $submitBtn = $(submitButtonSelector);
            const isModal = form.id === 'contactFormModal';

            this.disableSubmitButton($submitBtn, isModal);

            $.ajax({
                url: $form.attr('action'),
                type: 'POST',
                data: $form.serialize(),
                headers: {'X-CSRF-TOKEN': this.csrfToken},
                xhrFields: {withCredentials: true},
                success: () => this.handleSuccess($form, isModal),
                error: (xhr) => this.handleError(xhr, $form),
                complete: () => this.handleComplete($submitBtn, isModal)
            });
        }

        disableSubmitButton($submitBtn, isModal) {
            $submitBtn.prop('disabled', true)
                .text('Sending...');
        }

        handleSuccess($form, isModal) {
            $form[0].reset();
            if (isModal) {
                $(CONFIG.selectors.modalForm).remodal().close();
            }
            $(CONFIG.selectors.thankModal).remodal().open();
        }

        handleError(xhr, $form) {
            if (xhr.status === 422 && xhr.responseJSON?.errors) {
                this.displayValidationErrors(xhr.responseJSON.errors, $form);
            } else {
                console.error('Form submission error:', xhr);
                // Здесь можно добавить обработку других ошибок
            }
        }

        displayValidationErrors(errors, $form) {
            for (const field in errors) {
                const $input = $form.find(`[name="${field}"]`);
                const $label = $input.closest('.field_item').find('.label');
                $label.find('.error').remove();
                $label.append(`<label class="error">${errors[field][0]}</label>`);
            }
        }

        handleComplete($submitBtn, isModal) {
            $submitBtn.prop('disabled', false)
                .text(isModal ? 'Send a request' : 'Book a Consultation');
            refreshCaptcha();
        }
    }

    // Инициализация при загрузке документа
    $(document).ready(() => {
        new SendForm();
    });
})(jQuery);
