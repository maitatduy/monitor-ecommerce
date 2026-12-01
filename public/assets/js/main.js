document.querySelectorAll('[data-toggle]').forEach((button) => {
    const target = document.getElementById(button.getAttribute('aria-controls'));

    if (!target) {
        return;
    }

    const isMenu = button.classList.contains('site-header__toggle');

    const setOpen = (isOpen) => {
        target.classList.toggle('is-open', isOpen);
        button.setAttribute('aria-expanded', String(isOpen));

        if (isMenu) {
            button.setAttribute('aria-label', isOpen ? 'Đóng menu' : 'Mở menu');
        }
    };

    button.addEventListener('click', () => {
        setOpen(button.getAttribute('aria-expanded') !== 'true');
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && button.getAttribute('aria-expanded') === 'true') {
            setOpen(false);
            button.focus();
        }
    });
});

document.querySelectorAll('[data-password-toggle]').forEach((button) => {
    const input = document.getElementById(button.getAttribute('aria-controls'));

    if (!input) {
        return;
    }

    button.hidden = false;
    button.addEventListener('click', () => {
        const isVisible = input.type === 'password';
        input.type = isVisible ? 'text' : 'password';
        button.textContent = isVisible ? 'Ẩn' : 'Hiện';
        button.setAttribute('aria-label', isVisible ? 'Ẩn mật khẩu' : 'Hiện mật khẩu');
    });
});

const password = document.querySelector('#register-password');
const passwordConfirmation = document.querySelector('#register-password-confirmation');

if (password && passwordConfirmation) {
    const checkPasswords = () => {
        const isDifferent = passwordConfirmation.value !== '' && password.value !== passwordConfirmation.value;
        passwordConfirmation.setCustomValidity(isDifferent ? 'Mật khẩu nhập lại chưa khớp.' : '');
    };

    password.addEventListener('input', checkPasswords);
    passwordConfirmation.addEventListener('input', checkPasswords);
}

document.querySelectorAll('[data-auto-submit]').forEach((field) => {
    field.addEventListener('change', () => field.form.requestSubmit());
});

document.querySelectorAll('[data-demo-form]').forEach((form) => {
    const message = form.querySelector('.form-message');

    form.addEventListener('submit', (event) => {
        event.preventDefault();

        if (message) {
            message.hidden = false;
        }
    });
});

const gallery = document.querySelector('[data-gallery]');

if (gallery) {
    const mainImage = gallery.querySelector('[data-gallery-main]');
    const thumbnails = [...gallery.querySelectorAll('[data-gallery-thumbnail]')];
    let currentIndex = 0;

    const showImage = (index) => {
        currentIndex = (index + thumbnails.length) % thumbnails.length;
        const image = thumbnails[currentIndex].querySelector('img');

        mainImage.src = image.src;
        mainImage.alt = image.alt;
        thumbnails.forEach((thumbnail, i) => {
            thumbnail.setAttribute('aria-pressed', String(i === currentIndex));
        });
    };

    thumbnails.forEach((thumbnail, index) => {
        thumbnail.addEventListener('click', () => showImage(index));
    });
    gallery.querySelector('[data-gallery-previous]').addEventListener('click', () => showImage(currentIndex - 1));
    gallery.querySelector('[data-gallery-next]').addEventListener('click', () => showImage(currentIndex + 1));
}
