import axios from 'axios';
import { Head } from '@inertiajs/react';
import { useEffect, useMemo, useState } from 'react';
import AppLayout from '../../../../../resources/js/Components/AppLayout';

const emptyForm = {
    nama_peminjam: '',
    judul_buku: '',
    tanggal_pinjam: '',
    tanggal_kembali: '',
    status: 'Dipinjam',
    bukti: null,
};

const api = axios.create({
    headers: {
        Accept: 'application/json',
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content ?? '',
    },
});

function messageFrom(error) {
    return error.response?.data?.message ?? error.message ?? 'Terjadi kesalahan saat menghubungi server.';
}

function displayDate(date) {
    return date ? new Date(`${date}T00:00:00`).toLocaleDateString('id-ID') : '-';
}

export default function Index({ buku }) {
    const [rows, setRows] = useState([]);
    const [search, setSearch] = useState('');
    const [loading, setLoading] = useState(true);
    const [saving, setSaving] = useState(false);
    const [modalOpen, setModalOpen] = useState(false);
    const [editing, setEditing] = useState(null);
    const [form, setForm] = useState(emptyForm);
    const [errors, setErrors] = useState({});
    const [error, setError] = useState('');
    const [feedback, setFeedback] = useState('');

    async function loadRows() {
        setLoading(true);
        setError('');
        try {
            const response = await api.get('/peminjaman/data');
            setRows(response.data);
        } catch (requestError) {
            setError(`Gagal memuat data peminjaman: ${messageFrom(requestError)}`);
        } finally {
            setLoading(false);
        }
    }

    useEffect(() => {
        loadRows();
    }, []);

    const filteredRows = useMemo(() => {
        const term = search.trim().toLocaleLowerCase('id');
        if (!term) return rows;

        return rows.filter((row) =>
            [row.nama_peminjam, row.judul_buku, row.status]
                .some((value) => value.toLocaleLowerCase('id').includes(term)),
        );
    }, [rows, search]);

    function openCreate() {
        setEditing(null);
        setForm(emptyForm);
        setErrors({});
        setError('');
        setModalOpen(true);
    }

    function openEdit(row) {
        setEditing(row);
        setForm({
            nama_peminjam: row.nama_peminjam,
            judul_buku: row.judul_buku,
            tanggal_pinjam: row.tanggal_pinjam,
            tanggal_kembali: row.tanggal_kembali,
            status: row.status,
            bukti: null,
        });
        setErrors({});
        setError('');
        setModalOpen(true);
    }

    function updateField(event) {
        const { name, value, files } = event.target;
        setForm((current) => ({ ...current, [name]: files ? files[0] ?? null : value }));
        setErrors((current) => ({ ...current, [name]: undefined }));
    }

    async function submit(event) {
        event.preventDefault();
        setSaving(true);
        setErrors({});
        setError('');
        const payload = new FormData();

        Object.entries(form).forEach(([key, value]) => {
            if (value !== null && value !== '') payload.append(key, value);
        });

        try {
            if (editing) {
                payload.append('_method', 'PUT');
                await api.post(`/peminjaman/${editing.id}`, payload);
                setFeedback('Data peminjaman berhasil diperbarui.');
            } else {
                await api.post('/peminjaman', payload);
                setFeedback('Data peminjaman berhasil disimpan.');
            }

            setModalOpen(false);
            await loadRows();
        } catch (requestError) {
            if (requestError.response?.status === 422) {
                setErrors(requestError.response.data.errors ?? {});
                setError(requestError.response.data.message ?? 'Periksa kembali data yang diisi.');
            } else {
                setError(`Gagal menyimpan data: ${messageFrom(requestError)}`);
            }
        } finally {
            setSaving(false);
        }
    }

    async function deleteRow(row) {
        if (!window.confirm(`Hapus peminjaman ${row.nama_peminjam} untuk buku "${row.judul_buku}"?`)) return;

        setError('');
        try {
            await api.delete(`/peminjaman/${row.id}`);
            setFeedback('Data peminjaman berhasil dihapus.');
            await loadRows();
        } catch (requestError) {
            setError(`Gagal menghapus data: ${messageFrom(requestError)}`);
        }
    }

    return (
        <AppLayout>
            <Head title="Peminjaman" />
            <div className="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
                <div>
                    <div className="text-primary fw-semibold small text-uppercase mb-1">Transaksi</div>
                    <h1 className="h2 mb-1">Peminjaman Buku</h1>
                    <p className="text-secondary mb-0">Kelola peminjaman dan bukti transaksi dengan cepat.</p>
                </div>
                <button type="button" className="btn btn-primary" onClick={openCreate}>
                    <i className="bi bi-plus-lg me-2" />Tambah Peminjaman
                </button>
            </div>

            <div className="row g-3 mb-4">
                <div className="col-sm-6 col-lg-4">
                    <div className="card border-0 shadow-sm h-100">
                        <div className="card-body d-flex align-items-center gap-3">
                            <span className="rounded-3 bg-primary-subtle text-primary d-flex align-items-center justify-content-center"
                                  style={{ width: 48, height: 48 }}>
                                <i className="bi bi-journal-arrow-up fs-4" />
                            </span>
                            <div>
                                <div className="small text-secondary">Total transaksi</div>
                                <div className="h4 mb-0">{rows.length}</div>
                            </div>
                        </div>
                    </div>
                </div>
                <div className="col-sm-6 col-lg-4">
                    <div className="card border-0 shadow-sm h-100">
                        <div className="card-body d-flex align-items-center gap-3">
                            <span className="rounded-3 bg-warning-subtle text-warning-emphasis d-flex align-items-center justify-content-center"
                                  style={{ width: 48, height: 48 }}>
                                <i className="bi bi-hourglass-split fs-4" />
                            </span>
                            <div>
                                <div className="small text-secondary">Sedang dipinjam</div>
                                <div className="h4 mb-0">{rows.filter((row) => row.status === 'Dipinjam').length}</div>
                            </div>
                        </div>
                    </div>
                </div>
                <div className="col-sm-6 col-lg-4">
                    <div className="card border-0 shadow-sm h-100">
                        <div className="card-body d-flex align-items-center gap-3">
                            <span className="rounded-3 bg-success-subtle text-success d-flex align-items-center justify-content-center"
                                  style={{ width: 48, height: 48 }}>
                                <i className="bi bi-check2-circle fs-4" />
                            </span>
                            <div>
                                <div className="small text-secondary">Sudah dikembalikan</div>
                                <div className="h4 mb-0">{rows.filter((row) => row.status === 'Dikembalikan').length}</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {feedback && (
                <div className="alert alert-success alert-dismissible fade show" role="status">
                    <i className="bi bi-check-circle me-1" />{feedback}
                    <button className="btn-close" aria-label="Tutup" onClick={() => setFeedback('')} />
                </div>
            )}
            {error && (
                <div className="alert alert-danger" role="alert">
                    <i className="bi bi-exclamation-triangle me-1" />{error}
                </div>
            )}

            <section className="card border-0 shadow-sm">
                <div className="card-body">
                    <div className="row g-2 align-items-center mb-3">
                        <div className="col-md-6">
                            <div className="input-group">
                                <span className="input-group-text bg-white"><i className="bi bi-search" /></span>
                                <input
                                    className="form-control"
                                    type="search"
                                    value={search}
                                    onChange={(event) => setSearch(event.target.value)}
                                    placeholder="Cari nama, buku, atau status"
                                    aria-label="Cari data peminjaman"
                                />
                            </div>
                        </div>
                        <div className="col text-md-end text-secondary small">
                            {filteredRows.length} transaksi ditampilkan
                        </div>
                    </div>
                    <div className="table-responsive">
                        <table className="table align-middle table-hover mb-0">
                            <thead className="table-light">
                                <tr>
                                    <th>Peminjam</th>
                                    <th>Buku</th>
                                    <th>Tanggal</th>
                                    <th>Status</th>
                                    <th>Bukti</th>
                                    <th className="text-end">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                {loading ? (
                                    <tr><td colSpan="6" className="text-center py-5">
                                        <span className="spinner-border spinner-border-sm me-2" />Memuat data...
                                    </td></tr>
                                ) : filteredRows.length ? filteredRows.map((row) => (
                                    <tr key={row.id}>
                                        <td className="fw-semibold">{row.nama_peminjam}</td>
                                        <td>{row.judul_buku}</td>
                                        <td className="small text-secondary">
                                            {displayDate(row.tanggal_pinjam)}<br />
                                            <span className="text-muted">s.d. {displayDate(row.tanggal_kembali)}</span>
                                        </td>
                                        <td>
                                            <span className={`badge rounded-pill ${row.status === 'Dipinjam' ? 'text-bg-warning' : 'text-bg-success'}`}>
                                                {row.status}
                                            </span>
                                        </td>
                                        <td>
                                            {row.bukti_url ? (
                                                <a href={row.bukti_url} target="_blank" rel="noreferrer" className="text-decoration-none">
                                                    <i className="bi bi-paperclip me-1" />{row.nama_bukti || 'Lihat bukti'}
                                                </a>
                                            ) : <span className="text-secondary">Tidak ada</span>}
                                        </td>
                                        <td className="text-end text-nowrap">
                                            <button type="button" className="btn btn-sm btn-outline-primary me-1"
                                                    aria-label={`Ubah peminjaman ${row.nama_peminjam}`} onClick={() => openEdit(row)}>
                                                <i className="bi bi-pencil" />
                                            </button>
                                            <button type="button" className="btn btn-sm btn-outline-danger"
                                                    aria-label={`Hapus peminjaman ${row.nama_peminjam}`} onClick={() => deleteRow(row)}>
                                                <i className="bi bi-trash" />
                                            </button>
                                        </td>
                                    </tr>
                                )) : (
                                    <tr><td colSpan="6" className="text-center text-secondary py-5">
                                        <i className="bi bi-inbox fs-2 d-block mb-2" />
                                        {search ? 'Tidak ada transaksi yang cocok dengan pencarian.' : 'Belum ada data peminjaman.'}
                                    </td></tr>
                                )}
                            </tbody>
                        </table>
                    </div>
                </div>
            </section>

            {modalOpen && (
                <>
                    <div className="modal-backdrop show" />
                    <div className="modal d-block" role="dialog" aria-modal="true" aria-labelledby="loan-modal-title">
                        <div className="modal-dialog modal-dialog-centered">
                            <div className="modal-content border-0 shadow">
                                <form onSubmit={submit} encType="multipart/form-data">
                                    <div className="modal-header">
                                        <div>
                                            <h2 className="modal-title fs-5" id="loan-modal-title">
                                                {editing ? 'Ubah Peminjaman' : 'Tambah Peminjaman'}
                                            </h2>
                                            <p className="small text-secondary mb-0">Isi informasi transaksi dan unggah bukti.</p>
                                        </div>
                                        <button type="button" className="btn-close" onClick={() => setModalOpen(false)}
                                                aria-label="Tutup" />
                                    </div>
                                    <div className="modal-body">
                                        {error && (
                                            <div className="alert alert-danger py-2" role="alert">{error}</div>
                                        )}
                                        <div className="mb-3">
                                            <label className="form-label" htmlFor="nama_peminjam">Nama peminjam</label>
                                            <input id="nama_peminjam" name="nama_peminjam" className={`form-control ${errors.nama_peminjam ? 'is-invalid' : ''}`}
                                                   value={form.nama_peminjam} onChange={updateField} required />
                                            {errors.nama_peminjam && <div className="invalid-feedback">{errors.nama_peminjam[0]}</div>}
                                        </div>
                                        <div className="mb-3">
                                            <label className="form-label" htmlFor="judul_buku">Buku</label>
                                            <select id="judul_buku" name="judul_buku" className={`form-select ${errors.judul_buku ? 'is-invalid' : ''}`}
                                                    value={form.judul_buku} onChange={updateField} required>
                                                <option value="">Pilih buku</option>
                                                {form.judul_buku && !buku.some((item) => item.judul === form.judul_buku) && (
                                                    <option value={form.judul_buku}>{form.judul_buku}</option>
                                                )}
                                                {buku.map((item) => <option value={item.judul} key={item.id}>{item.judul}</option>)}
                                            </select>
                                            {errors.judul_buku && <div className="invalid-feedback">{errors.judul_buku[0]}</div>}
                                        </div>
                                        <div className="row g-3">
                                            <div className="col-sm-6">
                                                <label className="form-label" htmlFor="tanggal_pinjam">Tanggal pinjam</label>
                                                <input id="tanggal_pinjam" name="tanggal_pinjam" type="date"
                                                       className={`form-control ${errors.tanggal_pinjam ? 'is-invalid' : ''}`}
                                                       value={form.tanggal_pinjam} onChange={updateField} required />
                                                {errors.tanggal_pinjam && <div className="invalid-feedback">{errors.tanggal_pinjam[0]}</div>}
                                            </div>
                                            <div className="col-sm-6">
                                                <label className="form-label" htmlFor="tanggal_kembali">Tanggal kembali</label>
                                                <input id="tanggal_kembali" name="tanggal_kembali" type="date"
                                                       className={`form-control ${errors.tanggal_kembali ? 'is-invalid' : ''}`}
                                                       value={form.tanggal_kembali} onChange={updateField} required />
                                                {errors.tanggal_kembali && <div className="invalid-feedback">{errors.tanggal_kembali[0]}</div>}
                                            </div>
                                        </div>
                                        <div className="mt-3 mb-3">
                                            <label className="form-label" htmlFor="status">Status</label>
                                            <select id="status" name="status" className={`form-select ${errors.status ? 'is-invalid' : ''}`}
                                                    value={form.status} onChange={updateField} required>
                                                <option value="Dipinjam">Dipinjam</option>
                                                <option value="Dikembalikan">Dikembalikan</option>
                                            </select>
                                            {errors.status && <div className="invalid-feedback">{errors.status[0]}</div>}
                                        </div>
                                        <div>
                                            <label className="form-label" htmlFor="bukti">
                                                Bukti {editing ? '(opsional jika tidak diganti)' : ''}
                                            </label>
                                            <input id="bukti" name="bukti" type="file" accept=".jpg,.jpeg,.png,.pdf"
                                                   className={`form-control ${errors.bukti ? 'is-invalid' : ''}`}
                                                   onChange={updateField} required={!editing} />
                                            <div className="form-text">JPG, PNG, atau PDF; ukuran maksimal 2 MB.</div>
                                            {errors.bukti && <div className="invalid-feedback">{errors.bukti[0]}</div>}
                                            {editing?.bukti_url && (
                                                <a href={editing.bukti_url} target="_blank" rel="noreferrer" className="small d-inline-block mt-1">
                                                    Bukti saat ini: {editing.nama_bukti || 'Lihat berkas'}
                                                </a>
                                            )}
                                        </div>
                                    </div>
                                    <div className="modal-footer">
                                        <button type="button" className="btn btn-light" onClick={() => setModalOpen(false)}>
                                            Batal
                                        </button>
                                        <button type="submit" className="btn btn-primary" disabled={saving}>
                                            {saving && <span className="spinner-border spinner-border-sm me-2" />}
                                            {editing ? 'Simpan perubahan' : 'Simpan peminjaman'}
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </>
            )}
        </AppLayout>
    );
}
