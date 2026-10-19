import React, { useState, useEffect } from "react";
import LayoutAccount from "../../../Layouts/Account";
import { Head, usePage, Link } from "@inertiajs/inertia-react";
import { Inertia } from "@inertiajs/inertia";
import hasAnyPermission from "../../../Utils/Permissions";
import Pagination from "../../../Shared/Pagination";
import Delete from "../../../Shared/Delete";
import Swal from "sweetalert2";

export default function UserIndex() {
    const {
        users,
        provinces,
        cities,
        pendingCount,
        totalCount = 0,
        activeCount = 0,
        inactiveCount = 0,
        alasanList = {},
        filters,
        flash,
        auth,
    } = usePage().props;

    const [search, setSearch] = useState(filters?.q || "");
    const [selectedDpw, setSelectedDpw] = useState(filters?.province_id || "");
    const [selectedDpc, setSelectedDpc] = useState(filters?.city_id || "");
    const [statusKeaktifan, setStatusKeaktifan] = useState(filters?.status_keaktifan || "");

    // State untuk Modal Penonaktifan
    const [deactivateModal, setDeactivateModal] = useState({
        isOpen: false,
        user: null,
        alasan: "permintaan_sendiri",
        catatan: "",
        isSubmitting: false,
    });

    // Handle session flash messages
    useEffect(() => {
        if (flash?.success) {
            Swal.fire({
                icon: "success",
                title: "Berhasil!",
                text: flash.success,
                timer: 3000,
                showConfirmButton: false,
                toast: true,
                position: "top-end",
            });
        }
        if (flash?.error) {
            Swal.fire({
                icon: "error",
                title: "Peringatan",
                text: flash.error,
                confirmButtonColor: "#0f172a",
            });
        }
    }, [flash]);

    // Filter cities based on selected DPW
    const filteredCities = selectedDpw
        ? (cities || []).filter((city) => String(city.province_id) === String(selectedDpw))
        : (cities || []);

    const handleDpwChange = (e) => {
        const dpwId = e.target.value;
        setSelectedDpw(dpwId);
        setSelectedDpc(""); // reset DPC selection
    };

    const handleFilterSubmit = (e) => {
        if (e) e.preventDefault();
        Inertia.get("/account/users", {
            q: search,
            province_id: selectedDpw,
            city_id: selectedDpc,
            status_keaktifan: statusKeaktifan,
        }, {
            preserveState: true,
            replace: true,
        });
    };

    const handleStatusFilterChange = (newStatus) => {
        setStatusKeaktifan(newStatus);
        Inertia.get("/account/users", {
            q: search,
            province_id: selectedDpw,
            city_id: selectedDpc,
            status_keaktifan: newStatus,
        }, {
            preserveState: true,
            replace: true,
        });
    };

    const handleReset = () => {
        setSearch("");
        setSelectedDpw("");
        setSelectedDpc("");
        setStatusKeaktifan("");
        Inertia.get("/account/users", {}, {
            preserveState: true,
            replace: true,
        });
    };

    // Buka Modal Penonaktifan
    const openDeactivateModal = (targetUser) => {
        if (targetUser.id === auth?.user?.id) {
            Swal.fire({
                icon: "warning",
                title: "Aksi Ditolak",
                text: "Anda tidak dapat menonaktifkan akun Anda sendiri.",
                confirmButtonColor: "#0f172a",
            });
            return;
        }

        setDeactivateModal({
            isOpen: true,
            user: targetUser,
            alasan: "permintaan_sendiri",
            catatan: "",
            isSubmitting: false,
        });
    };

    const closeDeactivateModal = () => {
        setDeactivateModal({
            isOpen: false,
            user: null,
            alasan: "permintaan_sendiri",
            catatan: "",
            isSubmitting: false,
        });
    };

    // Submit Penonaktifan
    const handleDeactivateSubmit = (e) => {
        e.preventDefault();
        if (!deactivateModal.user) return;

        setDeactivateModal((prev) => ({ ...prev, isSubmitting: true }));

        Inertia.post(`/account/users/${deactivateModal.user.id}/deactivate`, {
            alasan_nonaktif: deactivateModal.alasan,
            catatan_nonaktif: deactivateModal.catatan,
        }, {
            preserveState: true,
            onSuccess: () => {
                closeDeactivateModal();
            },
            onError: (err) => {
                setDeactivateModal((prev) => ({ ...prev, isSubmitting: false }));
                Swal.fire({
                    icon: "error",
                    title: "Gagal Menonaktifkan",
                    text: err.alasan_nonaktif || "Terjadi kesalahan saat memproses penonaktifan.",
                    confirmButtonColor: "#dc2626",
                });
            },
            onFinish: () => {
                setDeactivateModal((prev) => ({ ...prev, isSubmitting: false }));
            }
        });
    };

    // Aksi Aktifkan Kembali (Re-Registrasi)
    const handleReactivate = (targetUser) => {
        if (targetUser.alasan_nonaktif === "meninggal_dunia") {
            Swal.fire({
                icon: "warning",
                title: "Status Permanen",
                text: "Anggota dengan status Meninggal Dunia tidak dapat diaktifkan kembali.",
                confirmButtonColor: "#0f172a",
            });
            return;
        }

        const alasanNama = targetUser.alasan_nonaktif_label || targetUser.alasan_nonaktif || "Nonaktif";

        Swal.fire({
            title: "Aktifkan Kembali Anggota?",
            html: `
                <div class="text-start p-2" style="font-size: 0.9rem; color: #334155;">
                    <p class="mb-2">Anda akan melakukan <strong>Re-Registrasi Keanggotaan</strong> sesuai SOP IKATWI untuk anggota berikut:</p>
                    <div style="background-color: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 10px; margin-bottom: 12px;">
                        <div><strong>Nama:</strong> ${targetUser.name}</div>
                        <div><strong>No. Anggota:</strong> ${targetUser.no_anggota || "-"}</div>
                        <div><strong>Alasan Nonaktif Saat Ini:</strong> <span class="badge bg-danger">${alasanNama}</span></div>
                    </div>
                    <p class="mb-0 text-muted" style="font-size: 0.82rem;">Setelah diaktifkan kembali, status anggota akan berubah menjadi <strong>Aktif</strong> dan nama anggota akan kembali muncul di pencarian publik.</p>
                </div>
            `,
            icon: "question",
            showCancelButton: true,
            confirmButtonColor: "#059669",
            cancelButtonColor: "#64748b",
            confirmButtonText: '<i class="fa fa-user-check me-1"></i> Ya, Aktifkan Kembali!',
            cancelButtonText: "Batal",
        }).then((result) => {
            if (result.isConfirmed) {
                Inertia.post(`/account/users/${targetUser.id}/reactivate`, {}, {
                    preserveState: true,
                });
            }
        });
    };

    const alasanOptions = [
        {
            value: "permintaan_sendiri",
            label: "1. Permintaan Sendiri",
            desc: "Berhenti atas permintaan anggota sendiri (Dapat diaktifkan kembali)",
            isPermanent: false,
        },
        {
            value: "pelanggaran",
            label: "2. Pelanggaran",
            desc: "Sanksi pelanggaran etik organisasi (Dapat diaktifkan kembali setelah masa sanksi)",
            isPermanent: false,
        },
        {
            value: "cuti",
            label: "3. Cuti Keanggotaan",
            desc: "Pengajuan masa cuti dari keanggotaan aktif (Dapat diaktifkan kembali)",
            isPermanent: false,
        },
        {
            value: "nonaktif_iuran",
            label: "4. Nonaktif Iuran",
            desc: "3 Tahun berturut-turut tidak membayar iuran wajib (Dapat diaktifkan kembali)",
            isPermanent: false,
        },
        {
            value: "meninggal_dunia",
            label: "5. Meninggal Dunia",
            desc: "Anggota telah berpulang (Status PERMANEN - Tidak dapat diaktifkan kembali)",
            isPermanent: true,
        },
    ];

    return (
        <LayoutAccount>
            <Head title="Manajemen User & Anggota - IKATWI" />

            <div className="users-page">
                {/* Header Section */}
                <div className="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
                    <div>
                        <h1 className="h4 text-dark fw-bold mb-1 d-flex align-items-center gap-2">
                            <i className="fa fa-users text-dark"></i>
                            <span>Manajemen User & Anggota</span>
                        </h1>
                        <p className="text-muted small mb-0">
                            Kelola seluruh data akun pengguna, nomor anggota, hak akses, status keaktifan (SOP Re-Registrasi), dan wilayah keanggotaan IKATWI.
                        </p>
                    </div>

                    <div className="d-flex flex-wrap gap-2">
                        {hasAnyPermission(["users.create"]) && (
                            <Link
                                href="/account/users/create"
                                className="btn btn-sm d-inline-flex align-items-center gap-2 px-3 py-2 text-white border-0 shadow-sm"
                                style={{
                                    backgroundColor: '#0f172a',
                                    borderRadius: '8px',
                                    fontWeight: 600,
                                    fontSize: '0.84rem'
                                }}
                            >
                                <i className="fa fa-user-plus"></i>
                                <span>Tambah User Baru</span>
                            </Link>
                        )}
                        <a
                            href="/account/export-users"
                            target="_blank"
                            rel="noopener noreferrer"
                            className="btn btn-sm d-inline-flex align-items-center gap-2 px-3 py-2 shadow-sm"
                            style={{
                                backgroundColor: '#ffffff',
                                border: '1px solid #cbd5e1',
                                color: '#334155',
                                borderRadius: '8px',
                                fontWeight: 600,
                                fontSize: '0.84rem'
                            }}
                        >
                            <i className="fa fa-file-excel" style={{ color: '#059669' }}></i>
                            <span>Export ke Excel</span>
                        </a>
                    </div>
                </div>

                {/* Notification Alert for Pending Verifications */}
                {pendingCount > 0 && (
                    <div
                        className="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3 p-3 mb-4 shadow-sm"
                        style={{
                            borderRadius: '10px',
                            backgroundColor: '#ffffff',
                            border: '1px solid #fcd34d',
                            borderLeft: '5px solid #d97706',
                        }}
                    >
                        <div className="d-flex align-items-center gap-3">
                            <div
                                className="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0"
                                style={{
                                    width: '42px',
                                    height: '42px',
                                    backgroundColor: '#fffbeb',
                                    border: '1px solid #fde68a',
                                    color: '#d97706',
                                    fontSize: '1.1rem'
                                }}
                            >
                                <i className="fa fa-user-clock"></i>
                            </div>
                            <div>
                                <div style={{ color: '#0f172a', fontSize: '0.92rem', fontWeight: 700 }} className="mb-0">
                                    Terdapat {pendingCount} Pendaftaran Anggota Baru Menunggu Verifikasi
                                </div>
                                <div style={{ color: '#475569', fontSize: '0.82rem', fontWeight: 500, marginTop: '2px' }}>
                                    Silakan periksa berkas pakta integritas dan terbitkan nomor anggota resmi.
                                </div>
                            </div>
                        </div>
                        <Link
                            href="/account/verifikasi-users"
                            className="btn btn-sm text-white fw-bold d-inline-flex align-items-center gap-2 px-3 py-2 flex-shrink-0 shadow-sm"
                            style={{
                                backgroundColor: '#d97706',
                                borderColor: '#d97706',
                                borderRadius: '8px',
                                fontSize: '0.84rem',
                                letterSpacing: '0.01em'
                            }}
                        >
                            <span>Buka Verifikasi</span>
                            <i className="fa fa-arrow-right"></i>
                        </Link>
                    </div>
                )}

                {/* Status Keaktifan Quick Tabs */}
                <div className="card border-0 shadow-sm mb-4" style={{ borderRadius: '12px', backgroundColor: '#ffffff', border: '1px solid #e2e8f0' }}>
                    <div className="card-body p-3 d-flex flex-wrap align-items-center justify-content-between gap-3">
                        <div className="d-flex flex-wrap align-items-center gap-2">
                            <span className="small fw-bold text-dark me-1 d-inline-flex align-items-center gap-1.5">
                                <i className="fa fa-toggle-on text-primary"></i>
                                <span>Status Keaktifan:</span>
                            </span>

                            {/* Tombol Semua Anggota */}
                            <button
                                type="button"
                                onClick={() => handleStatusFilterChange("")}
                                className="btn btn-sm d-inline-flex align-items-center gap-2 px-3 py-1.5 rounded-pill fw-semibold shadow-sm"
                                style={{
                                    fontSize: '0.82rem',
                                    backgroundColor: statusKeaktifan === "" ? '#0f172a' : '#ffffff',
                                    borderColor: statusKeaktifan === "" ? '#0f172a' : '#cbd5e1',
                                    color: statusKeaktifan === "" ? '#ffffff' : '#334155',
                                    transition: 'all 0.15s ease',
                                }}
                            >
                                <span>Semua Anggota</span>
                                <span
                                    style={{
                                        backgroundColor: statusKeaktifan === "" ? 'rgba(255, 255, 255, 0.2)' : '#f1f5f9',
                                        color: statusKeaktifan === "" ? '#ffffff' : '#475569',
                                        border: statusKeaktifan === "" ? '1px solid rgba(255, 255, 255, 0.3)' : '1px solid #cbd5e1',
                                        fontSize: '0.72rem',
                                        fontWeight: 700,
                                        borderRadius: '12px',
                                        padding: '1px 8px',
                                        lineHeight: '1.4',
                                        display: 'inline-block',
                                    }}
                                >
                                    {totalCount}
                                </span>
                            </button>

                            {/* Tombol Anggota Aktif */}
                            <button
                                type="button"
                                onClick={() => handleStatusFilterChange("active")}
                                className="btn btn-sm d-inline-flex align-items-center gap-2 px-3 py-1.5 rounded-pill fw-semibold shadow-sm"
                                style={{
                                    fontSize: '0.82rem',
                                    backgroundColor: statusKeaktifan === "active" ? '#059669' : '#ffffff',
                                    borderColor: statusKeaktifan === "active" ? '#059669' : '#cbd5e1',
                                    color: statusKeaktifan === "active" ? '#ffffff' : '#334155',
                                    transition: 'all 0.15s ease',
                                }}
                            >
                                <i className={`fa fa-check-circle ${statusKeaktifan === "active" ? "text-white" : "text-success"}`}></i>
                                <span>Anggota Aktif</span>
                                <span
                                    style={{
                                        backgroundColor: statusKeaktifan === "active" ? 'rgba(255, 255, 255, 0.25)' : '#ecfdf5',
                                        color: statusKeaktifan === "active" ? '#ffffff' : '#047857',
                                        border: statusKeaktifan === "active" ? '1px solid rgba(255, 255, 255, 0.35)' : '1px solid #a7f3d0',
                                        fontSize: '0.72rem',
                                        fontWeight: 700,
                                        borderRadius: '12px',
                                        padding: '1px 8px',
                                        lineHeight: '1.4',
                                        display: 'inline-block',
                                    }}
                                >
                                    {activeCount}
                                </span>
                            </button>

                            {/* Tombol Anggota Nonaktif */}
                            <button
                                type="button"
                                onClick={() => handleStatusFilterChange("inactive")}
                                className="btn btn-sm d-inline-flex align-items-center gap-2 px-3 py-1.5 rounded-pill fw-semibold shadow-sm"
                                style={{
                                    fontSize: '0.82rem',
                                    backgroundColor: statusKeaktifan === "inactive" ? '#dc2626' : '#ffffff',
                                    borderColor: statusKeaktifan === "inactive" ? '#dc2626' : '#cbd5e1',
                                    color: statusKeaktifan === "inactive" ? '#ffffff' : '#334155',
                                    transition: 'all 0.15s ease',
                                }}
                            >
                                <i className={`fa fa-ban ${statusKeaktifan === "inactive" ? "text-white" : "text-danger"}`}></i>
                                <span>Anggota Nonaktif</span>
                                <span
                                    style={{
                                        backgroundColor: statusKeaktifan === "inactive" ? 'rgba(255, 255, 255, 0.25)' : '#fef2f2',
                                        color: statusKeaktifan === "inactive" ? '#ffffff' : '#991b1b',
                                        border: statusKeaktifan === "inactive" ? '1px solid rgba(255, 255, 255, 0.35)' : '1px solid #fecaca',
                                        fontSize: '0.72rem',
                                        fontWeight: 700,
                                        borderRadius: '12px',
                                        padding: '1px 8px',
                                        lineHeight: '1.4',
                                        display: 'inline-block',
                                    }}
                                >
                                    {inactiveCount}
                                </span>
                            </button>
                        </div>

                        {/* Dropdown specific alasan if user wants granular filtering */}
                        <div className="d-flex align-items-center gap-2">
                            <label className="small fw-bold text-muted mb-0" style={{ fontSize: '0.78rem' }}>
                                Alasan Spesifik:
                            </label>
                            <select
                                className="form-select form-select-sm"
                                value={["active", "inactive", ""].includes(statusKeaktifan) ? "" : statusKeaktifan}
                                onChange={(e) => handleStatusFilterChange(e.target.value)}
                                style={{ height: '34px', borderRadius: '8px', fontSize: '0.8rem', minWidth: '180px', borderColor: '#cbd5e1' }}
                            >
                                <option value="">Semua Alasan Nonaktif</option>
                                {alasanOptions.map((opt) => (
                                    <option key={opt.value} value={opt.value}>
                                        {opt.label}
                                    </option>
                                ))}
                            </select>
                        </div>
                    </div>
                </div>

                {/* SOP Re-Registrasi Info Card (Muncul saat filter Nonaktif dipilih) */}
                {statusKeaktifan === "inactive" && (
                    <div
                        className="p-3.5 rounded-4 mb-4 shadow-sm"
                        style={{
                            backgroundColor: '#ecfdf5',
                            border: '1.5px solid #a7f3d0',
                            borderLeft: '5px solid #059669',
                        }}
                    >
                        <div className="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-2">
                            <div className="d-flex align-items-center gap-2">
                                <span className="rounded-circle d-flex align-items-center justify-content-center" style={{ width: 28, height: 28, backgroundColor: '#d1fae5', color: '#047857' }}>
                                    <i className="fa fa-book-bookmark"></i>
                                </span>
                                <h6 className="mb-0 fw-bold" style={{ color: '#065f46' }}>
                                    SOP Re-Registrasi Keanggotaan IKATWI
                                </h6>
                            </div>
                            <span className="badge bg-success rounded-pill px-2.5 py-1" style={{ fontSize: '0.72rem' }}>
                                Alur Re-Aktivasi Resmi
                            </span>
                        </div>
                        <p className="text-secondary small mb-2" style={{ fontSize: '0.82rem', lineHeight: 1.5 }}>
                            Halaman ini memuat daftar anggota berstatus nonaktif. Sesuai <strong>SOP Re-Registrasi Keanggotaan IKATWI</strong>, anggota nomor 1 s/d 4 dapat diaktifkan kembali dengan mengklik tombol hijau <strong><i className="fa fa-user-check text-success"></i> Aktifkan Kembali</strong> pada kolom <strong>Aksi</strong> di tabel bawah.
                        </p>
                        <div className="d-flex flex-wrap gap-2">
                            <span className="badge rounded-pill bg-white text-dark border px-2.5 py-1" style={{ fontSize: '0.72rem' }}>
                                1. Re-registrasi Berhenti Atas Permintaan Sendiri
                            </span>
                            <span className="badge rounded-pill bg-white text-dark border px-2.5 py-1" style={{ fontSize: '0.72rem' }}>
                                2. Re-registrasi Sanksi Pelanggaran Etik
                            </span>
                            <span className="badge rounded-pill bg-white text-dark border px-2.5 py-1" style={{ fontSize: '0.72rem' }}>
                                3. Re-registrasi Cuti Keanggotaan
                            </span>
                            <span className="badge rounded-pill bg-white text-dark border px-2.5 py-1" style={{ fontSize: '0.72rem' }}>
                                4. Re-registrasi Nonaktif Iuran (3 Tahun)
                            </span>
                            <span className="badge rounded-pill bg-danger-subtle text-danger border border-danger-subtle px-2.5 py-1" style={{ fontSize: '0.72rem' }}>
                                5. Meninggal Dunia (Permanen - Tidak Dapat Diaktifkan)
                            </span>
                        </div>
                    </div>
                )}

                {/* Filter & Search Card */}
                <div className="card border-0 shadow-sm mb-4" style={{ borderRadius: '12px', backgroundColor: '#ffffff', border: '1px solid #e2e8f0' }}>
                    <div className="card-body p-3 p-md-4">
                        <form onSubmit={handleFilterSubmit} className="row g-3 align-items-end">
                            {/* Search Input */}
                            <div className="col-12 col-md-4">
                                <label className="form-label small fw-bold text-dark mb-1">
                                    <i className="fa fa-search me-1 text-muted"></i> Cari Pengguna
                                </label>
                                <input
                                    type="text"
                                    className="form-control form-control-sm"
                                    placeholder="Nama, No Anggota, Email, NIK..."
                                    value={search}
                                    onChange={(e) => setSearch(e.target.value)}
                                    style={{ height: '40px', borderRadius: '8px', borderColor: '#cbd5e1', backgroundColor: '#f8fafc', fontSize: '0.85rem', color: '#1e293b' }}
                                />
                            </div>

                            {/* Filter DPW */}
                            <div className="col-12 col-sm-6 col-md-3">
                                <label className="form-label small fw-bold text-dark mb-1">
                                    <i className="fa fa-landmark me-1 text-muted"></i> Filter DPW (Provinsi)
                                </label>
                                <select
                                    className="form-select form-select-sm"
                                    value={selectedDpw}
                                    onChange={handleDpwChange}
                                    style={{ height: '40px', borderRadius: '8px', borderColor: '#cbd5e1', backgroundColor: '#f8fafc', fontSize: '0.85rem', color: '#1e293b' }}
                                >
                                    <option value="">Semua Wilayah DPW</option>
                                    {(provinces || []).map((prov) => (
                                        <option key={prov.id} value={prov.id}>
                                            {prov.name}
                                        </option>
                                    ))}
                                </select>
                            </div>

                            {/* Filter DPC */}
                            <div className="col-12 col-sm-6 col-md-3">
                                <label className="form-label small fw-bold text-dark mb-1">
                                    <i className="fa fa-city me-1 text-muted"></i> Filter DPC (Kota/Kab)
                                </label>
                                <select
                                    className="form-select form-select-sm"
                                    value={selectedDpc}
                                    onChange={(e) => setSelectedDpc(e.target.value)}
                                    style={{ height: '40px', borderRadius: '8px', borderColor: '#cbd5e1', backgroundColor: '#f8fafc', fontSize: '0.85rem', color: '#1e293b' }}
                                >
                                    <option value="">Semua Cabang DPC</option>
                                    {filteredCities.map((city) => (
                                        <option key={city.id} value={city.id}>
                                            {city.name}
                                        </option>
                                    ))}
                                </select>
                            </div>

                            {/* Action Buttons */}
                            <div className="col-12 col-md-2 d-flex gap-2">
                                <button
                                    type="submit"
                                    className="btn btn-sm flex-fill d-inline-flex align-items-center justify-content-center gap-2 text-white border-0 shadow-sm"
                                    style={{
                                        height: '40px',
                                        borderRadius: '8px',
                                        fontWeight: 600,
                                        backgroundColor: '#0f172a',
                                        fontSize: '0.85rem'
                                    }}
                                >
                                    <i className="fa fa-filter"></i>
                                    <span>Filter</span>
                                </button>
                                {(search || selectedDpw || selectedDpc || statusKeaktifan) && (
                                    <button
                                        type="button"
                                        onClick={handleReset}
                                        className="btn btn-sm d-inline-flex align-items-center justify-content-center"
                                        style={{ height: '40px', borderRadius: '8px', width: '40px', borderColor: '#cbd5e1', backgroundColor: '#ffffff', color: '#64748b', border: '1px solid #cbd5e1' }}
                                        title="Reset Filter"
                                    >
                                        <i className="fa fa-undo"></i>
                                    </button>
                                )}
                            </div>
                        </form>
                    </div>
                </div>

                {/* Main Table Card */}
                <div className="card border-0 shadow-sm" style={{ borderRadius: '12px', overflow: 'hidden', backgroundColor: '#ffffff', border: '1px solid #cbd5e1' }}>
                    <div className="card-header bg-white border-bottom py-3 px-4 d-flex justify-content-between align-items-center" style={{ borderColor: '#e2e8f0' }}>
                        <div className="d-flex align-items-center gap-2">
                            <i className="fa fa-users text-dark fs-5"></i>
                            <span className="fw-bold text-dark" style={{ fontSize: '0.95rem' }}>Daftar Anggota Terdaftar</span>
                            {statusKeaktifan === "inactive" && (
                                <span className="badge bg-danger rounded-pill px-2.5 py-1 ms-2" style={{ fontSize: '0.74rem' }}>
                                    Hanya Anggota Nonaktif
                                </span>
                            )}
                            {statusKeaktifan === "active" && (
                                <span className="badge bg-success rounded-pill px-2.5 py-1 ms-2" style={{ fontSize: '0.74rem' }}>
                                    Hanya Anggota Aktif
                                </span>
                            )}
                        </div>
                        <div
                            className="d-inline-flex align-items-center gap-1 px-3 py-1 rounded-pill"
                            style={{ backgroundColor: '#f1f5f9', border: '1px solid #cbd5e1', color: '#0f172a', fontSize: '0.8rem', fontWeight: 600 }}
                        >
                            <span className="text-muted fw-normal">Total:</span> <strong className="text-dark">{users.total}</strong> user
                        </div>
                    </div>

                    <div className="card-body p-0">
                        {users.data.length > 0 ? (
                            <div className="table-responsive">
                                <table className="table table-custom align-middle mb-0">
                                    <thead>
                                        <tr>
                                            <th className="ps-4" style={{ width: '5%', textAlign: 'center' }}>No</th>
                                            <th style={{ width: '6%', textAlign: 'center' }}>Foto</th>
                                            <th style={{ width: '13%' }}>No. Anggota</th>
                                            <th style={{ width: '23%' }}>Nama Lengkap & Kontak</th>
                                            <th style={{ width: '18%' }}>Status Keaktifan</th>
                                            <th style={{ width: '17%' }}>Wilayah (DPW / DPC)</th>
                                            <th style={{ width: '9%' }}>Role</th>
                                            <th className="pe-4" style={{ width: '12%', textAlign: 'center', minWidth: '155px' }}>Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        {users.data.map((user, index) => {
                                            const rowNumber = index + 1 + (users.current_page - 1) * users.per_page;
                                            const isUserInactive = user.is_active === false;
                                            const isMeninggal = user.alasan_nonaktif === "meninggal_dunia";

                                            return (
                                                <tr key={user.id} style={{ backgroundColor: isUserInactive ? '#fffbfb' : 'transparent' }}>
                                                    <td className="ps-4 text-center">
                                                        <span className="table-num-pill">{rowNumber}</span>
                                                    </td>
                                                    <td className="text-center">
                                                        <div className="position-relative d-inline-block">
                                                            <img
                                                                src={user.image || "/assets/images/user.png"}
                                                                alt={user.name}
                                                                className="rounded-circle"
                                                                style={{
                                                                    width: '40px',
                                                                    height: '40px',
                                                                    objectFit: 'cover',
                                                                    border: isUserInactive ? '2px solid #ef4444' : '2px solid #cbd5e1',
                                                                    boxShadow: '0 1px 3px rgba(0,0,0,0.08)',
                                                                    filter: isUserInactive ? 'grayscale(35%)' : 'none'
                                                                }}
                                                                onError={(e) => {
                                                                    e.target.onerror = null;
                                                                    e.target.src = "/assets/images/user.png";
                                                                }}
                                                            />
                                                            {isUserInactive && (
                                                                <span
                                                                    className="position-absolute bottom-0 end-0 rounded-circle bg-danger border border-white"
                                                                    style={{ width: '12px', height: '12px' }}
                                                                    title="Anggota Nonaktif"
                                                                ></span>
                                                            )}
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <span className="badge-no-anggota">
                                                            <i className="fa fa-id-card me-1 text-primary" style={{ fontSize: '0.75rem' }}></i>
                                                            {user.no_anggota || "-"}
                                                        </span>
                                                    </td>
                                                    <td>
                                                        <div className="fw-bold" style={{ fontSize: '0.92rem', color: isUserInactive ? '#7f1d1d' : '#0f172a', letterSpacing: '-0.01em' }}>
                                                            {user.name}
                                                        </div>
                                                        {user.email && (
                                                            <div className="d-flex align-items-center gap-1 mt-0.5" style={{ color: '#475569', fontSize: '0.8rem', fontWeight: 500 }}>
                                                                <i className="fa fa-envelope text-muted" style={{ fontSize: '0.72rem' }}></i>
                                                                <span>{user.email}</span>
                                                            </div>
                                                        )}
                                                        {user.phone && (
                                                            <div className="d-flex align-items-center gap-1 mt-0.5" style={{ color: '#64748b', fontSize: '0.75rem' }}>
                                                                <i className="fa fa-phone text-muted" style={{ fontSize: '0.7rem' }}></i>
                                                                <span>{user.phone}</span>
                                                            </div>
                                                        )}
                                                    </td>
                                                    <td>
                                                        {isUserInactive ? (
                                                            <div>
                                                                {/* Label Merah Nonaktif */}
                                                                <div
                                                                    className="d-inline-flex align-items-center gap-1.5 px-2.5 py-1 rounded-pill shadow-sm mb-1"
                                                                    style={{
                                                                        backgroundColor: '#fef2f2',
                                                                        color: '#991b1b',
                                                                        border: '1.5px solid #f87171',
                                                                        fontSize: '0.75rem',
                                                                        fontWeight: 700
                                                                    }}
                                                                >
                                                                    <i className="fa fa-ban text-danger" style={{ fontSize: '0.75rem' }}></i>
                                                                    <span>Nonaktif: {user.alasan_nonaktif_label || user.alasan_nonaktif || "Nonaktif"}</span>
                                                                </div>

                                                                {user.tgl_nonaktif && (
                                                                    <div className="text-muted" style={{ fontSize: '0.7rem' }}>
                                                                        <i className="fa fa-calendar-alt me-1 text-secondary"></i>
                                                                        {new Date(user.tgl_nonaktif).toLocaleDateString('id-ID', {
                                                                            day: 'numeric',
                                                                            month: 'short',
                                                                            year: 'numeric'
                                                                        })}
                                                                    </div>
                                                                )}

                                                                {user.catatan_nonaktif && (
                                                                    <div className="text-secondary small fst-italic text-truncate mt-0.5" style={{ maxWidth: '220px', fontSize: '0.72rem' }} title={user.catatan_nonaktif}>
                                                                        "{user.catatan_nonaktif}"
                                                                    </div>
                                                                )}
                                                            </div>
                                                        ) : (
                                                            <div>
                                                                <span
                                                                    style={{
                                                                        backgroundColor: '#ecfdf5',
                                                                        color: '#047857',
                                                                        border: '1px solid #a7f3d0',
                                                                        fontSize: '0.74rem',
                                                                        fontWeight: 700,
                                                                        borderRadius: '20px',
                                                                        padding: '3px 10px',
                                                                        display: 'inline-flex',
                                                                        alignItems: 'center',
                                                                        gap: '5px'
                                                                    }}
                                                                >
                                                                    <i className="fa fa-check-circle" style={{ color: '#059669', fontSize: '0.75rem' }}></i>
                                                                    Anggota Aktif
                                                                </span>
                                                                <div className="text-muted mt-1" style={{ fontSize: '0.7rem' }}>
                                                                    Terverifikasi Resmi
                                                                </div>
                                                            </div>
                                                        )}
                                                    </td>
                                                    <td>
                                                        <div
                                                            style={{
                                                                backgroundColor: '#f0fdf4',
                                                                color: '#166534',
                                                                border: '1px solid #bbf7d0',
                                                                fontSize: '0.78rem',
                                                                fontWeight: 700,
                                                                borderRadius: '6px',
                                                                padding: '3px 9px',
                                                                display: 'inline-flex',
                                                                alignItems: 'center',
                                                                gap: '6px'
                                                            }}
                                                        >
                                                            <i className="fa fa-landmark text-success" style={{ fontSize: '0.72rem' }}></i>
                                                            <span>{user.province?.name || "Belum diatur"}</span>
                                                        </div>
                                                        <div className="d-flex align-items-center gap-1 mt-1" style={{ color: '#334155', fontSize: '0.78rem', fontWeight: 600 }}>
                                                            <i className="fa fa-city text-secondary" style={{ fontSize: '0.72rem' }}></i>
                                                            <span>{user.city?.name || "Belum diatur"}</span>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div className="d-flex flex-wrap gap-1">
                                                            {user.roles && user.roles.length > 0 ? (
                                                                user.roles.map((role, rIndex) => {
                                                                    const roleLower = role.name?.toLowerCase() || '';
                                                                    const isAdmin = roleLower.includes('admin');
                                                                    return (
                                                                        <span
                                                                            key={rIndex}
                                                                            style={{
                                                                                backgroundColor: isAdmin ? '#fef2f2' : '#f1f5f9',
                                                                                color: isAdmin ? '#991b1b' : '#334155',
                                                                                border: isAdmin ? '1px solid #fecaca' : '1px solid #cbd5e1',
                                                                                fontSize: '0.74rem',
                                                                                fontWeight: 700,
                                                                                borderRadius: '6px',
                                                                                padding: '3px 8px',
                                                                                display: 'inline-flex',
                                                                                alignItems: 'center',
                                                                                gap: '4px'
                                                                            }}
                                                                        >
                                                                            <i className={isAdmin ? "fa fa-shield-alt text-danger" : "fa fa-user text-muted"} style={{ fontSize: '0.7rem' }}></i>
                                                                            {role.name}
                                                                        </span>
                                                                    );
                                                                })
                                                            ) : (
                                                                <span
                                                                    style={{
                                                                        backgroundColor: '#f1f5f9',
                                                                        color: '#475569',
                                                                        border: '1px solid #cbd5e1',
                                                                        fontSize: '0.74rem',
                                                                        fontWeight: 600,
                                                                        borderRadius: '6px',
                                                                        padding: '3px 8px'
                                                                    }}
                                                                >
                                                                    member
                                                                </span>
                                                            )}
                                                        </div>
                                                    </td>
                                                    <td className="pe-4 text-center" style={{ minWidth: '155px' }}>
                                                        <div className="d-flex justify-content-center align-items-center" style={{ gap: '10px' }}>
                                                            {/* Tombol Re-aktivasi (Aktifkan Kembali) jika Nonaktif */}
                                                            {isUserInactive && hasAnyPermission(["users.edit"]) && (
                                                                isMeninggal ? (
                                                                    <button
                                                                        type="button"
                                                                        disabled
                                                                        className="btn btn-sm d-inline-flex align-items-center justify-content-center"
                                                                        style={{
                                                                            width: '34px',
                                                                            height: '34px',
                                                                            borderRadius: '8px',
                                                                            backgroundColor: '#f1f5f9',
                                                                            border: '1px solid #cbd5e1',
                                                                            color: '#94a3b8',
                                                                            cursor: 'not-allowed'
                                                                        }}
                                                                        title="Meninggal Dunia: Status Permanen (Tidak dapat diaktifkan kembali)"
                                                                    >
                                                                        <i className="fa fa-lock" style={{ fontSize: '0.8rem' }}></i>
                                                                    </button>
                                                                ) : (
                                                                    <button
                                                                        type="button"
                                                                        onClick={() => handleReactivate(user)}
                                                                        className="btn btn-sm d-inline-flex align-items-center justify-content-center shadow-sm"
                                                                        style={{
                                                                            width: '34px',
                                                                            height: '34px',
                                                                            borderRadius: '8px',
                                                                            backgroundColor: '#ecfdf5',
                                                                            border: '1px solid #86efac',
                                                                            color: '#059669',
                                                                        }}
                                                                        title="Aktifkan Kembali Keanggotaan (SOP Re-Registrasi)"
                                                                    >
                                                                        <i className="fa fa-user-check" style={{ fontSize: '0.85rem' }}></i>
                                                                    </button>
                                                                )
                                                            )}

                                                            {/* Tombol Nonaktifkan jika Aktif */}
                                                            {!isUserInactive && hasAnyPermission(["users.edit"]) && (
                                                                <button
                                                                    type="button"
                                                                    onClick={() => openDeactivateModal(user)}
                                                                    className="btn btn-sm d-inline-flex align-items-center justify-content-center shadow-sm"
                                                                    style={{
                                                                        width: '34px',
                                                                        height: '34px',
                                                                        borderRadius: '8px',
                                                                        backgroundColor: '#fff1f2',
                                                                        border: '1px solid #fecdd3',
                                                                        color: '#e11d48',
                                                                    }}
                                                                    title="Nonaktifkan Anggota Ini"
                                                                >
                                                                    <i className="fa fa-user-slash" style={{ fontSize: '0.82rem' }}></i>
                                                                </button>
                                                            )}

                                                            {/* Tombol Edit */}
                                                            {hasAnyPermission(["users.edit"]) && (
                                                                <Link
                                                                    href={`/account/users/${user.id}/edit`}
                                                                    className="btn btn-sm d-inline-flex align-items-center justify-content-center shadow-sm"
                                                                    style={{
                                                                        width: '34px',
                                                                        height: '34px',
                                                                        borderRadius: '8px',
                                                                        backgroundColor: '#eff6ff',
                                                                        border: '1px solid #93c5fd',
                                                                        color: '#1d4ed8'
                                                                    }}
                                                                    title="Edit Data User"
                                                                >
                                                                    <i className="fa fa-pen" style={{ fontSize: '0.8rem' }}></i>
                                                                </Link>
                                                            )}

                                                            {/* Tombol Hapus */}
                                                            {hasAnyPermission(["users.delete"]) && (
                                                                <Delete
                                                                    URL={"/account/users"}
                                                                    id={user.id}
                                                                    className="btn btn-sm d-inline-flex align-items-center justify-content-center shadow-sm"
                                                                    style={{
                                                                        width: '34px',
                                                                        height: '34px',
                                                                        borderRadius: '8px',
                                                                        backgroundColor: '#fef2f2',
                                                                        border: '1px solid #fca5a5',
                                                                        color: '#dc2626'
                                                                    }}
                                                                    title="Hapus User Permanen"
                                                                />
                                                            )}
                                                        </div>
                                                    </td>
                                                </tr>
                                            );
                                        })}
                                    </tbody>
                                </table>
                            </div>
                        ) : (
                            <div className="p-5 text-center">
                                <div
                                    className="d-inline-flex align-items-center justify-content-center rounded-circle mb-3"
                                    style={{ width: '64px', height: '64px', backgroundColor: '#f1f5f9', color: '#64748b' }}
                                >
                                    <i className="fa fa-users fs-2"></i>
                                </div>
                                <h5 className="fw-bold text-dark">Tidak Ada Data Pengguna</h5>
                                <p className="text-muted small mb-3">
                                    Tidak ada data pengguna yang sesuai dengan filter yang dipilih.
                                </p>
                                {(search || selectedDpw || selectedDpc || statusKeaktifan) && (
                                    <button
                                        onClick={handleReset}
                                        className="btn btn-sm btn-outline-secondary rounded-pill px-3"
                                    >
                                        <i className="fa fa-undo me-1"></i> Reset Filter
                                    </button>
                                )}
                            </div>
                        )}
                    </div>

                    {/* Pagination Footer */}
                    {users.data.length > 0 && (
                        <div className="card-footer bg-white border-top py-3 px-4 d-flex flex-column flex-sm-row justify-content-between align-items-center gap-2" style={{ borderColor: '#e2e8f0' }}>
                            <div className="text-muted small">
                                Menampilkan <strong>{users.data.length}</strong> dari <strong>{users.total}</strong> pengguna
                            </div>
                            <Pagination links={users.links} align="end" />
                        </div>
                    )}
                </div>
            </div>

            {/* Modal Dialog Penonaktifan Anggota */}
            {deactivateModal.isOpen && deactivateModal.user && (
                <div
                    className="modal fade show d-block"
                    tabIndex="-1"
                    style={{ backgroundColor: 'rgba(15, 23, 42, 0.65)', backdropFilter: 'blur(3px)', zIndex: 1060 }}
                >
                    <div className="modal-dialog modal-dialog-centered" style={{ maxWidth: '560px' }}>
                        <div className="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
                            <form onSubmit={handleDeactivateSubmit}>
                                {/* Modal Header */}
                                <div className="modal-header bg-danger text-white py-3 px-4 d-flex align-items-center justify-content-between border-0">
                                    <div className="d-flex align-items-center gap-2">
                                        <div
                                            className="rounded-circle d-flex align-items-center justify-content-center"
                                            style={{ width: '34px', height: '34px', backgroundColor: 'rgba(255, 255, 255, 0.2)' }}
                                        >
                                            <i className="fa fa-user-slash text-white"></i>
                                        </div>
                                        <h6 className="modal-title fw-bold mb-0 text-white">
                                            Konfirmasi Penonaktifan Anggota
                                        </h6>
                                    </div>
                                    <button
                                        type="button"
                                        className="btn-close btn-close-white"
                                        onClick={closeDeactivateModal}
                                        disabled={deactivateModal.isSubmitting}
                                    ></button>
                                </div>

                                {/* Modal Body */}
                                <div className="modal-body p-4">
                                    {/* Member Info Card */}
                                    <div
                                        className="d-flex align-items-center gap-3 p-3 rounded-3 mb-3"
                                        style={{ backgroundColor: '#f8fafc', border: '1px solid #e2e8f0' }}
                                    >
                                        <img
                                            src={deactivateModal.user.image || "/assets/images/user.png"}
                                            alt={deactivateModal.user.name}
                                            className="rounded-circle flex-shrink-0"
                                            style={{ width: '48px', height: '48px', objectFit: 'cover', border: '2px solid #cbd5e1' }}
                                            onError={(e) => {
                                                e.target.onerror = null;
                                                e.target.src = "/assets/images/user.png";
                                            }}
                                        />
                                        <div className="overflow-hidden">
                                            <div className="fw-bold text-dark fs-6 text-truncate">
                                                {deactivateModal.user.name}
                                            </div>
                                            <div className="d-flex align-items-center gap-2 text-muted small mt-0.5">
                                                <span>No. Anggota: <strong>{deactivateModal.user.no_anggota || "-"}</strong></span>
                                                <span>•</span>
                                                <span>{deactivateModal.user.city?.name || deactivateModal.user.province?.name || "-"}</span>
                                            </div>
                                        </div>
                                    </div>

                                    {/* Notice */}
                                    <div
                                        className="alert p-3 mb-3 d-flex align-items-start gap-2 border-0"
                                        style={{ backgroundColor: '#fff1f2', color: '#9f1239', borderRadius: '8px', fontSize: '0.82rem' }}
                                    >
                                        <i className="fa fa-info-circle mt-0.5 flex-shrink-0 fs-6"></i>
                                        <div>
                                            Data anggota <strong>tidak akan dihapus</strong>. Status keanggotaan akan ditandai dengan <strong>Label Merah</strong> dan disembunyikan dari pencarian anggota publik website.
                                        </div>
                                    </div>

                                    {/* Opsi Alasan Penonaktifan */}
                                    <div className="mb-3">
                                        <label className="form-label small fw-bold text-dark mb-1.5 d-flex align-items-center gap-1.5">
                                            <i className="fa fa-list-check text-danger"></i>
                                            <span>Pilih Alasan Penonaktifan: <span className="text-danger">*</span></span>
                                        </label>
                                        <div className="d-flex flex-column gap-2">
                                            {alasanOptions.map((opt) => (
                                                <label
                                                    key={opt.value}
                                                    className="d-flex align-items-start gap-2.5 p-2.5 rounded-3 border cursor-pointer"
                                                    style={{
                                                        backgroundColor: deactivateModal.alasan === opt.value
                                                            ? (opt.isPermanent ? '#fef2f2' : '#f0fdf4')
                                                            : '#ffffff',
                                                        borderColor: deactivateModal.alasan === opt.value
                                                            ? (opt.isPermanent ? '#f87171' : '#86efac')
                                                            : '#e2e8f0',
                                                        cursor: 'pointer',
                                                        transition: 'all 0.15s ease'
                                                    }}
                                                >
                                                    <input
                                                        type="radio"
                                                        name="alasan_nonaktif"
                                                        value={opt.value}
                                                        checked={deactivateModal.alasan === opt.value}
                                                        onChange={(e) => setDeactivateModal((prev) => ({ ...prev, alasan: e.target.value }))}
                                                        className="mt-1"
                                                    />
                                                    <div className="flex-grow-1">
                                                        <div className="d-flex align-items-center justify-content-between">
                                                            <strong style={{ fontSize: '0.85rem', color: deactivateModal.alasan === opt.value ? '#0f172a' : '#334155' }}>
                                                                {opt.label}
                                                            </strong>
                                                            {opt.isPermanent ? (
                                                                <span className="badge bg-danger rounded-pill" style={{ fontSize: '0.68rem' }}>
                                                                    Permanen
                                                                </span>
                                                            ) : (
                                                                <span className="badge bg-success rounded-pill" style={{ fontSize: '0.68rem' }}>
                                                                    SOP Re-Registrasi
                                                                </span>
                                                            )}
                                                        </div>
                                                        <div className="text-muted small" style={{ fontSize: '0.76rem', marginTop: '2px' }}>
                                                            {opt.desc}
                                                        </div>
                                                    </div>
                                                </label>
                                            ))}
                                        </div>
                                    </div>

                                    {/* Catatan Tambahan (Opsional) */}
                                    <div className="mb-2">
                                        <label className="form-label small fw-bold text-dark mb-1">
                                            Catatan / Nomor SK Penonaktifan (Opsional):
                                        </label>
                                        <textarea
                                            className="form-control form-control-sm"
                                            rows="2"
                                            placeholder="Contoh: Berdasarkan SK Pengurus No. 042/IKATWI/2026 atau catatan pelunasan iuran..."
                                            value={deactivateModal.catatan}
                                            onChange={(e) => setDeactivateModal((prev) => ({ ...prev, catatan: e.target.value }))}
                                            style={{ borderRadius: '8px', borderColor: '#cbd5e1', fontSize: '0.84rem' }}
                                        ></textarea>
                                    </div>
                                </div>

                                {/* Modal Footer */}
                                <div className="modal-footer bg-light py-2.5 px-4 d-flex justify-content-end gap-2 border-0">
                                    <button
                                        type="button"
                                        className="btn btn-sm btn-light border px-3 py-2 fw-semibold"
                                        style={{ borderRadius: '8px', color: '#475569' }}
                                        onClick={closeDeactivateModal}
                                        disabled={deactivateModal.isSubmitting}
                                    >
                                        Batal
                                    </button>
                                    <button
                                        type="submit"
                                        className="btn btn-sm btn-danger px-4 py-2 fw-bold d-inline-flex align-items-center gap-2 shadow-sm"
                                        style={{ borderRadius: '8px', backgroundColor: '#dc2626', borderColor: '#dc2626' }}
                                        disabled={deactivateModal.isSubmitting}
                                    >
                                        {deactivateModal.isSubmitting ? (
                                            <>
                                                <span className="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                                                <span>Menyimpan...</span>
                                            </>
                                        ) : (
                                            <>
                                                <i className="fa fa-user-slash"></i>
                                                <span>Konfirmasi Nonaktifkan</span>
                                            </>
                                        )}
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            )}
        </LayoutAccount>
    );
}