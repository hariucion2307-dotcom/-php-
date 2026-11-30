
/**
 * JavaScript-файл приложения Eventora.
 *
 * Отвечает за интерактивные элементы сайта:
 * - подтверждение выхода из аккаунта;
 * - показ и скрытие пароля;
 * - подтверждение удаления записей;
 * - проверку форм перед отправкой;
 * - закрытие уведомлений.
 *
 * @package Eventora
 */

document.addEventListener('DOMContentLoaded', function () {

    /**
     * Подтверждение выхода из аккаунта.
     */
    const logoutLinks = document.querySelectorAll('.logout-link');

    logoutLinks.forEach(function (link) {
        link.addEventListener('click', function (event) {
            const answer = confirm(
                'Вы действительно хотите выйти из аккаунта?'
            );

            if (!answer) {
                event.preventDefault();
            }
        });
    });


    /**
     * Показ и скрытие пароля.
     */
    const passwordButtons = document.querySelectorAll('.toggle-password');

    passwordButtons.forEach(function (button) {
        button.addEventListener('click', function () {

            const inputId = button.dataset.target;
            const passwordInput = document.getElementById(inputId);

            if (passwordInput) {

                if (passwordInput.type === 'password') {
                    passwordInput.type = 'text';
                    button.textContent = 'Скрыть';
                } else {
                    passwordInput.type = 'password';
                    button.textContent = 'Показать';
                }

            }
        });
    });


    /**
     * Подтверждение удаления записей.
     */
    const deleteLinks = document.querySelectorAll('.delete-link');

    deleteLinks.forEach(function (link) {
        link.addEventListener('click', function (event) {

            const answer = confirm(
                'Вы действительно хотите удалить эту запись?'
            );

            if (!answer) {
                event.preventDefault();
            }

        });
    });


    /**
     * Проверка обязательных полей форм.
     */
    const forms = document.querySelectorAll('form[data-validate]');

    forms.forEach(function (form) {

        form.addEventListener('submit', function (event) {

            const requiredFields = form.querySelectorAll('[required]');

            let isValid = true;

            requiredFields.forEach(function (field) {

                if (!field.value.trim()) {
                    isValid = false;
                    field.classList.add('input-error');
                } else {
                    field.classList.remove('input-error');
                }

            });

            if (!isValid) {
                event.preventDefault();
                alert('Пожалуйста, заполните все обязательные поля.');
            }

        });

    });


    /**
     * Автоматическое закрытие уведомлений.
     */
    const alerts = document.querySelectorAll('.alert[data-auto-dismiss]');

    alerts.forEach(function (alert) {

        const delay = Number(alert.dataset.autoDismiss) || 5000;

        setTimeout(function () {
            alert.style.opacity = '0';

            setTimeout(function () {
                alert.remove();
            }, 300);

        }, delay);

    });


    /**
     * Удаление класса ошибки при вводе данных.
     */
    const inputs = document.querySelectorAll('input, textarea, select');

    inputs.forEach(function (input) {

        input.addEventListener('input', function () {
            input.classList.remove('input-error');
        });

        input.addEventListener('change', function () {
            input.classList.remove('input-error');
        });

    });

});
