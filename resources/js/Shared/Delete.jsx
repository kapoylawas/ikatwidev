//import react
import React from "react";

//import inertia adapter
import { Inertia } from "@inertiajs/inertia";

//import Sweet Alert
import Swal from "sweetalert2";

export default function Delete({ URL, id, className, style, title }) {
    //method destroy
    const destroy = async (id) => {
        //show sweet alert
        Swal.fire({
            title: "Apakah Anda yakin?",
            text: "Data yang dihapus tidak dapat dikembalikan!",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#dc2626",
            cancelButtonColor: "#64748b",
            confirmButtonText: "Ya, Hapus!",
            cancelButtonText: "Batal",
        }).then((result) => {
            if (result.isConfirmed) {
                //delete
                Inertia.delete(`${URL}/${id}`);

                Swal.fire({
                    title: "Berhasil!",
                    text: "Data berhasil dihapus!",
                    icon: "success",
                    showConfirmButton: false,
                    timer: 2000,
                });
            }
        });
    };

    return (
        <button
            onClick={() => destroy(id)}
            className={className || "btn btn-danger btn-sm"}
            style={style}
            title={title || "Hapus"}
        >
            <i className="fa fa-trash"></i>
        </button>
    );
}
