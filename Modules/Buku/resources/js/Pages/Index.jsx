import { Head, Link, router } from '@inertiajs/react';
import { useState } from 'react';
import AppLayout from '../../../../../resources/js/Components/AppLayout';

export default function Index({ buku, search, canManage }) {
    const [query, setQuery] = useState(search);

    function searchBooks(event) {
        event.preventDefault();
        router.get('/bukus', { search: query }, { preserveState: true, replace: true });
    }

    function deleteBook(book) {
        if (window.confirm(`Hapus buku "${book.judul}"?`)) {
            router.delete(`/bukus/${book.id}`, { preserveScroll: true });
        }
    }

    return (
        <AppLayout>
            <Head title="Koleksi Buku" />
            <div className="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
                <div>
                    <div className="text-primary fw-semibold small text-uppercase mb-1">Perpustakaan</div>
                    <h1 className="h2 mb-1">Koleksi Buku</h1>
                    <p className="text-secondary mb-0">Temukan koleksi bacaan yang tersedia di SiPustaka.</p>
                </div>
                {canManage && (
                    <Link href="/bukus/create" className="btn btn-primary">
                        <i className="bi bi-plus-lg me-2" />Tambah Buku
                    </Link>
                )}
            </div>

            <section className="card border-0 shadow-sm mb-4">
                <div className="card-body">
                    <form onSubmit={searchBooks} className="row g-2 align-items-center">
                        <div className="col-md-8 col-lg-9">
                            <label className="visually-hidden" htmlFor="book-search">Cari buku</label>
                            <div className="input-group">
                                <span className="input-group-text bg-white"><i className="bi bi-search" /></span>
                                <input
                                    id="book-search"
                                    type="search"
                                    className="form-control"
                                    value={query}
                                    onChange={(event) => setQuery(event.target.value)}
                                    placeholder="Cari judul, penulis, atau penerbit"
                                />
                            </div>
                        </div>
                        <div className="col-md-auto">
                            <button type="submit" className="btn btn-outline-primary">Cari koleksi</button>
                        </div>
                        {search && (
                            <div className="col-md-auto">
                                <Link href="/bukus" className="btn btn-link text-secondary">Reset</Link>
                            </div>
                        )}
                        <div className="col text-md-end text-secondary small">
                            {buku.total} judul buku
                        </div>
                    </form>
                </div>
            </section>

            {buku.data.length > 0 ? (
                <div className="row g-3">
                    {buku.data.map((book) => (
                        <div className="col-sm-6 col-xl-4" key={book.id}>
                            <article className="card h-100 border-0 shadow-sm">
                                <div className="card-body p-4">
                                    <div className="d-flex justify-content-between align-items-start mb-3">
                                        <div className="rounded-3 bg-primary-subtle text-primary d-flex align-items-center justify-content-center"
                                             style={{ width: 48, height: 48 }}>
                                            <i className="bi bi-book-half fs-4" />
                                        </div>
                                        <span className={`badge rounded-pill ${book.stok > 0 ? 'text-bg-success' : 'text-bg-secondary'}`}>
                                            {book.stok > 0 ? `${book.stok} tersedia` : 'Stok habis'}
                                        </span>
                                    </div>
                                    <h2 className="h5 mb-2">{book.judul}</h2>
                                    <p className="text-secondary mb-3">
                                        <i className="bi bi-person me-2" />{book.penulis}
                                    </p>
                                    <div className="border-top pt-3 d-flex justify-content-between small text-secondary">
                                        <span><i className="bi bi-building me-1" />{book.penerbit}</span>
                                        <span>{book.tahun_terbit}</span>
                                    </div>
                                </div>
                                {canManage && (
                                    <div className="card-footer bg-white border-0 pt-0 px-4 pb-3 d-flex gap-2">
                                        <Link href={`/bukus/${book.id}/edit`} className="btn btn-sm btn-outline-primary">
                                            <i className="bi bi-pencil me-1" />Ubah
                                        </Link>
                                        <button type="button" className="btn btn-sm btn-outline-danger"
                                                onClick={() => deleteBook(book)}>
                                            <i className="bi bi-trash me-1" />Hapus
                                        </button>
                                    </div>
                                )}
                            </article>
                        </div>
                    ))}
                </div>
            ) : (
                <div className="card border-0 shadow-sm">
                    <div className="card-body text-center py-5">
                        <i className="bi bi-journal-x display-5 text-secondary" />
                        <h2 className="h5 mt-3">{search ? 'Buku tidak ditemukan' : 'Belum ada koleksi buku'}</h2>
                        <p className="text-secondary mb-0">
                            {search ? 'Coba kata kunci lain.' : 'Buku yang ditambahkan akan muncul di sini.'}
                        </p>
                    </div>
                </div>
            )}

            {buku.links.length > 3 && (
                <nav aria-label="Navigasi halaman koleksi" className="mt-4">
                    <ul className="pagination justify-content-center">
                        {buku.links.map((link, index) => {
                            const label = link.label
                                .replace('&laquo; Previous', 'Sebelumnya')
                                .replace('Next &raquo;', 'Berikutnya')
                                .replace('&laquo;', '«')
                                .replace('&raquo;', '»');

                            return (
                                <li className={`page-item ${link.active ? 'active' : ''} ${!link.url ? 'disabled' : ''}`}
                                    key={`${index}-${label}`}>
                                    {link.url ? (
                                        <Link href={link.url} className="page-link" dangerouslySetInnerHTML={{ __html: label }} />
                                    ) : (
                                        <span className="page-link" dangerouslySetInnerHTML={{ __html: label }} />
                                    )}
                                </li>
                            );
                        })}
                    </ul>
                </nav>
            )}
        </AppLayout>
    );
}
