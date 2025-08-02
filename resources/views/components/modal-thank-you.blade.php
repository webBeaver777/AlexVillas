<!-- Модальное окно с благодарностью (Remodal) -->

<style>
    .remodal--thank-you .remodal-content {
        text-align: center;
        padding: 2rem;
        font-family: 'Manrope', sans-serif;
        /* Применяем шрифт, используемый на сайте */
    }

    .remodal--thank-you .remodal-thank-you-icon {
        font-size: 3rem;
        color: #4CAF50;
        /* Цвет, соответствующий вашему стилю */
        margin-bottom: 1rem;
    }

    .remodal--thank-you .remodal-title {
        font-size: 1.5rem;
        font-weight: 700;
        color: #4CAF50;
        /* Цвет заголовка в соответствии с сайтом */
        margin-bottom: 1rem;
    }

    .remodal--thank-you .remodal-description {
        margin-bottom: 1.5rem;
        color: #666;
        /* Темно-серый цвет текста */
        font-size: 1rem;
        line-height: 1.5;
    }

    .remodal--thank-you .remodal-confirm {
        background: #fdb525;
        /* Цвет кнопки в соответствии с сайтом */
        color: white;
        border: none;
        padding: 0.75rem 1.5rem;
        border-radius: 25px;
        /* Более округлые края кнопки */
        cursor: pointer;
        font-weight: 600;
        font-size: 1rem;
        transition: background 0.3s;
    }

    .remodal--thank-you .remodal-confirm:hover {
        background: #dea024;
        /* Цвет кнопки при наведении */
    }

    .remodal--thank-you .remodal-confirm:active,
    .remodal--thank-you .remodal-confirm:focus {
        background: #fdb525;
        /* Цвет кнопки при клике или фокусе */
    }
</style>

<div id="modal_thank" class="remodal remodal--thank-you" data-remodal-id="modal_thank"
    data-remodal-options="hashTracking: false">
    <button type="button" class="remodal-close" data-remodal-action="close">
        &times; <!-- Простой крестик вместо иконки -->
    </button>

    <div class="remodal-content">
        <h3 class="remodal-title">Thank you !</h3>
        <p class="remodal-description">We will get back to you as soon as possible. Thank you for your time !</p>
        <button class="remodal-confirm" data-remodal-action="confirm">Back</button>
    </div>
</div>
