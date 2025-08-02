(function($) {
    'use strict';

    // Конфигурационные константы
    const CAPTCHA_CONFIG = {
        selectors: {
            captchaImage: '.captcha-image'
        },
        queryParams: {
            reload: 'reload'
        }
    };

    // Класс для работы с капчей
    class CaptchaManager {
        constructor() {
            this.$captchaImage = $(CAPTCHA_CONFIG.selectors.captchaImage);
            this.initialSrc = this.getInitialSrc();
        }

        getInitialSrc() {
            const currentSrc = this.$captchaImage.attr('src');
            return currentSrc ? currentSrc.split('?')[0] : '';
        }

        refresh() {
            if (!this.initialSrc) return;

            const newSrc = this.generateNewCaptchaUrl();
            this.$captchaImage.attr('src', newSrc);
        }

        generateNewCaptchaUrl() {
            const timestamp = Date.now();
            return `${this.initialSrc}?${CAPTCHA_CONFIG.queryParams.reload}=${timestamp}`;
        }
    }

    // Глобальная функция для совместимости с существующим кодом
    window.refreshCaptcha = function() {
        const captchaManager = new CaptchaManager();
        captchaManager.refresh();
    };

})(jQuery);
