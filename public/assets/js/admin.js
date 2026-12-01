document.querySelectorAll('[data-table-search]').forEach((input) => {
    const table = document.getElementById(input.dataset.tableSearch);

    if (!table) {
        return;
    }

    const rows = [...table.tBodies[0].rows];
    const emptyMessage = document.getElementById(`${table.id}-empty`);
    const normalize = (text) => text.normalize('NFD').replace(/[̀-ͯ]/g, '').replace(/đ/gi, 'd').toLowerCase();

    input.addEventListener('input', () => {
        const keyword = normalize(input.value.trim());
        let visibleCount = 0;

        rows.forEach((row) => {
            row.hidden = !normalize(row.textContent).includes(keyword);
            visibleCount += row.hidden ? 0 : 1;
        });

        emptyMessage.hidden = visibleCount > 0;
    });
});

const openDialog = (dialog) => {
    const message = dialog.querySelector('.form-message');

    if (message) {
        message.hidden = true;
    }

    dialog.showModal();
};

const deleteDialog = document.getElementById('delete-dialog');

document.querySelectorAll('[data-delete]').forEach((button) => {
    button.addEventListener('click', () => {
        deleteDialog.querySelector('[data-delete-name]').textContent = button.dataset.delete;
        openDialog(deleteDialog);
    });
});

document.querySelectorAll('[data-dialog-open]').forEach((button) => {
    button.addEventListener('click', () => {
        const dialog = document.getElementById(button.dataset.dialogOpen);
        const form = dialog.querySelector('form');

        form.reset();
        dialog.querySelector('[data-dialog-title]').textContent = button.dataset.dialogTitle;

        Object.entries(JSON.parse(button.dataset.values || '{}')).forEach(([name, value]) => {
            form.elements[name].value = value;
        });

        openDialog(dialog);
    });
});

document.querySelectorAll('[data-dialog-close]').forEach((button) => {
    button.addEventListener('click', () => button.closest('dialog').close());
});

document.querySelectorAll('[data-image-input]').forEach((input) => {
    const preview = document.getElementById(input.dataset.imageInput);
    const originalSource = preview.src;
    let objectUrl = null;

    input.addEventListener('change', () => {
        if (objectUrl) {
            URL.revokeObjectURL(objectUrl);
        }

        const file = input.files[0];
        objectUrl = file ? URL.createObjectURL(file) : null;
        preview.src = objectUrl || originalSource;
    });
});
