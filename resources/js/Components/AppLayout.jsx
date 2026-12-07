import { Link, usePage } from '@inertiajs/react';

export default function AppLayout({ children }) {
    const { props, url } = usePage();
    const auth = props.auth ?? { user: null };
    const flash = props.flash ?? {};
    const active = (path) => url.startsWith(path);

    return (
        <>
            <nav className="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm">
                <div className="container">
                    <a className="navbar-brand fw-bold" href="/dashboard">
                        <i className="bi bi-journal-bookmark-fill me-2" />
                        SiPustaka
                    </a>
                    <div className="navbar-nav me-auto">
                        <a className="nav-link" href="/dashboard">Dashboard</a>
                        <Link className={`nav-link ${active('/bukus') ? 'active fw-semibold' : ''}`} href="/bukus">
                            Buku
                        </Link>
                        <Link className={`nav-link ${active('/peminjaman') ? 'active fw-semibold' : ''}`} href="/peminjaman">
                            Peminjaman
                        </Link>
                        {auth.user?.isAdmin && (
                            <a className="nav-link" href="/admin/users">Kelola User</a>
                        )}
                    </div>
                    <div className="d-flex align-items-center gap-2 text-white">
                        <span><i className="bi bi-person-circle me-1" />{auth.user?.name}</span>
                        <span className={`badge ${auth.user?.isAdmin ? 'text-bg-danger' : 'text-bg-light'}`}>
                            {auth.user?.role}
                        </span>
                        <form action="/logout" method="POST" className="mb-0">
                            <input type="hidden" name="_token" value={document.querySelector('meta[name="csrf-token"]')?.content ?? ''} />
                            <button className="btn btn-sm btn-outline-light">
                                <i className="bi bi-box-arrow-right me-1" />Keluar
                            </button>
                        </form>
                    </div>
                </div>
            </nav>

            <main className="container py-4">
                {flash.success && (
                    <div className="alert alert-success alert-dismissible fade show" role="alert">
                        <i className="bi bi-check-circle me-1" />{flash.success}
                        <button className="btn-close" data-bs-dismiss="alert" aria-label="Tutup" />
                    </div>
                )}
                {flash.error && (
                    <div className="alert alert-danger alert-dismissible fade show" role="alert">
                        <i className="bi bi-exclamation-triangle me-1" />{flash.error}
                        <button className="btn-close" data-bs-dismiss="alert" aria-label="Tutup" />
                    </div>
                )}
                {children}
            </main>

            <footer className="text-center text-muted small pb-4">
                SiPustaka &copy; {new Date().getFullYear()} - Praktikum PABW
            </footer>
        </>
    );
}
