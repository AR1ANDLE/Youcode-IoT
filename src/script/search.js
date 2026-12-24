const form = document.querySelector('#searchForm');

form.addEventListener('submit', async (e) => {
    const formData = new FormData(form);
    e.preventDefault();

    const name = formData.get('name');
    const filter = formData.get('filter');

    if(name.trim() === '' ) {
        await Swal.fire({
            icon: 'error',
            title: 'Error',
            text: 'Please fill in the search field.',
        });
        return;
    }

    const regex = {
        name: /^[\p{L}\p{N}][\p{L}\p{N} _-]{1,49}$/u,
        filter: /^(En ligne|Hors ligne|En maintenance)$/,
    };

    if (!regex.name.test(name)) {
        await Swal.fire({
            icon: 'error',
            title: 'Error',
            text: 'Invalid name format.',
        });
        return;
    }

    if (filter && !regex.filter.test(filter)) {
        await Swal.fire({
            icon: 'error',
            title: 'Error',
            text: 'Invalid filter format.',
        });
        return;
    }

    const url = new URL(form.action, window.location.href);
    url.searchParams.set('name', name);
    url.searchParams.set('filter', filter);

    window.location.href = url.toString();

});