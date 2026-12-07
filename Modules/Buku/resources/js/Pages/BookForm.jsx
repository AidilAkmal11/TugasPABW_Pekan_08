import { Head, Link, useForm } from '@inertiajs/react';
import AppLayout from '../../../../../resources/js/Components/AppLayout';

const fields = [
    { name: 'judul', label: 'Judul buku', type: 'text', placeholder: 'Contoh: Laskar Pelangi' },
    { name: 'penulis', label: 'Penulis', type: 'text', placeholder: 'Nama penulis' },
    { name: 'penerbit', label: 'Penerbit', type: 'text', placeholder: 'Nama penerbit' },
    { name: 'tahun_terbit', label: 'Tahun terbit', type: 'number', placeholder: '2024' },
    { name: 'stok', label: 'Jumlah stok', type: 'number', placeholder: '0' },
];

export default function BookForm({ book = null }) {
    const editing = book !== null;
    const form = useForm({
        judul: book?.judul ?? '',
        penulis: book?.penulis ?? '',
        penerbit: book?.penerbit ?? '',
        tahun_terbit: book?.tahun_terbit ?? new Date().getFullYear(),
        stok: book?.stok ?? 0,
    });

    function submit(event) {
        event.preventDefault();
        if (editing) {
            form.put(`/bukus/${book.id}`);
        } else {
            form.post('/bukus');
        }
    }

    return (
        <AppLayout>
            <Head title={editing ? 'Ubah Buku' : 'Tambah Buku'} />
            <div className="mb-4">
                <Link href="/bukus" className="text-decoration-none small">
                    <i className="bi bi-arrow-left me-2" />Kembali ke koleksi
                </Link>
                <h1 className="h2 mt-3 mb-1">{editing ? 'Perbarui data buku' : 'Tambahkan buku baru'}</h1>
                <p className="text-secondary mb-0">Lengkapi informasi koleksi perpustakaan.</p>
            </div>

            <div className="card border-0 shadow-sm">
                <div className="card-body p-4">
                    <form onSubmit={submit}>
                        <div className="row g-3">
                            {fields.map((field) => (
                                <div className={field.name === 'judul' ? 'col-12' : 'col-md-6'} key={field.name}>
                                    <label className="form-label" htmlFor={field.name}>{field.label}</label>
                                    <input
                                        id={field.name}
                                        type={field.type}
                                        min={field.name === 'tahun_terbit' ? 1900 : field.name === 'stok' ? 0 : undefined}
                                        max={field.name === 'tahun_terbit' ? new Date().getFullYear() : undefined}
                                        className={`form-control ${form.errors[field.name] ? 'is-invalid' : ''}`}
                                        value={form.data[field.name]}
                                        placeholder={field.placeholder}
                                        onChange={(event) => form.setData(field.name, event.target.value)}
                                    />
                                    {form.errors[field.name] && (
                                        <div className="invalid-feedback">{form.errors[field.name]}</div>
                                    )}
                                </div>
                            ))}
                        </div>
                        <div className="d-flex justify-content-end gap-2 mt-4">
                            <Link href="/bukus" className="btn btn-light">Batal</Link>
                            <button type="submit" className="btn btn-primary" disabled={form.processing}>
                                {form.processing && <span className="spinner-border spinner-border-sm me-2" />}
                                {editing ? 'Simpan perubahan' : 'Simpan buku'}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </AppLayout>
    );
}
