import { createRoot } from 'react-dom/client';
import { createInertiaApp } from '@inertiajs/react';

const pages = import.meta.glob('../../Modules/**/resources/js/Pages/**/*.jsx');

createInertiaApp({
    resolve: (name) => {
        const path = `../../Modules/${name.replace('/', '/resources/js/Pages/')}.jsx`;
        const page = pages[path];

        if (!page) {
            throw new Error(`Halaman Inertia tidak ditemukan: ${name}`);
        }

        return page();
    },
    setup({ el, App, props }) {
        createRoot(el).render(<App {...props} />);
    },
    progress: {
        color: '#3157d5',
    },
});
