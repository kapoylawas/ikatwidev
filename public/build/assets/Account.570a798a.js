import{r as x,u as A,R as e,L as r,d as T}from"./app.b78df162.js";import{S as R,N as U,d as C,u as L,m as D,j as k,B as O,a as z,c as S,A as B,D as E}from"./Dropdown.5973d653.js";const _=x.exports.createContext(null),F=["as","active","eventKey"];function H(l,n){if(l==null)return{};var i={},d=Object.keys(l),o,t;for(t=0;t<d.length;t++)o=d[t],!(n.indexOf(o)>=0)&&(i[o]=l[o]);return i}function K({key:l,onClick:n,active:i,id:d,role:o,disabled:t}){const s=x.exports.useContext(R),f=x.exports.useContext(U),u=x.exports.useContext(_);let p=i;const c={role:o};if(f){!o&&f.role==="tablist"&&(c.role="tab");const g=f.getControllerId(l!=null?l:null),b=f.getControlledId(l!=null?l:null);c[C("event-key")]=l,c.id=g||d,p=i==null&&l!=null?f.activeKey===l:i,(p||!(u!=null&&u.unmountOnExit)&&!(u!=null&&u.mountOnEnter))&&(c["aria-controls"]=b)}return c.role==="tab"&&(c["aria-selected"]=p,p||(c.tabIndex=-1),t&&(c.tabIndex=-1,c["aria-disabled"]=!0)),c.onClick=L(g=>{t||(n==null||n(g),l!=null&&s&&!g.isPropagationStopped()&&s(l,g))}),[c,{isActive:p}]}const V=x.exports.forwardRef((l,n)=>{let{as:i=O,active:d,eventKey:o}=l,t=H(l,F);const[s,f]=K(Object.assign({key:D(o,t.href),active:d},t));return s[C("active")]=f.isActive,k.exports.jsx(i,Object.assign({},t,s,{ref:n}))});V.displayName="NavItem";const W=x.exports.forwardRef(({bsPrefix:l,className:n,as:i=B,active:d,eventKey:o,disabled:t=!1,...s},f)=>{l=z(l,"nav-link");const[u,p]=K({key:D(o,s.href),active:d,disabled:t,...s});return k.exports.jsx(i,{...s,...u,ref:f,disabled:t,className:S(n,l,t&&"disabled",p.isActive&&"active")})});W.displayName="NavLink";const G=W,M=x.exports.forwardRef(({id:l,title:n,children:i,bsPrefix:d,className:o,rootCloseEvent:t,menuRole:s,disabled:f,active:u,renderMenuOnMount:p,menuVariant:c,...g},b)=>{const N=z(void 0,"nav-item");return k.exports.jsxs(E,{ref:b,...g,className:S(o,N),children:[k.exports.jsx(E.Toggle,{id:l,eventKey:null,active:u,disabled:f,childBsPrefix:d,as:G,children:n}),k.exports.jsx(E.Menu,{role:s,renderOnMount:p,rootCloseEvent:t,variant:c,children:i})]})});M.displayName="NavDropdown";const v=Object.assign(M,{Item:E.Item,ItemText:E.ItemText,Divider:E.Divider,Header:E.Header});function a(l){const{auth:n}=A().props;let i=n.permissions,d=!1;return l.forEach(function(o){i[o]&&(d=!0)}),d}function q(){var h,w;const{url:l,props:n}=A(),i=n==null?void 0:n.auth,d=async m=>{m.preventDefault(),T.Inertia.post("/logout")},o=m=>m==="/account/dashboard"?l==="/account/dashboard"||l==="/account":m==="/account/users"?(l==="/account/users"||l.startsWith("/account/users/"))&&!l.includes("status_keaktifan=inactive"):m.includes("status_keaktifan=inactive")?l.includes("status_keaktifan=inactive"):l.startsWith(m),t=m=>o(m)?"sidebar-item active":"sidebar-item",s=i==null?void 0:i.user,f=(i==null?void 0:i.roles)&&Array.isArray(i.roles)?i.roles:s!=null&&s.roles?s.roles.map(m=>typeof m=="string"?m:m.name):[],u=f.some(m=>m!=="member"),p=a(["roles.index","permissions.index","users.index","verifPengajuan.index","verifPengajuanDpw.index","verifPengajuanDpc.index","dpw.index","dpc.index","wilayah.index","pengurus.index","categories.index","sliders.index"]),c=u||p,b=f.find(m=>m!=="member")||((w=(h=s==null?void 0:s.roles)==null?void 0:h[0])==null?void 0:w.name)||(s==null?void 0:s.status_anggota)||"Anggota",N=s!=null&&s.name?s.name.charAt(0).toUpperCase():"A";return e.createElement(e.Fragment,null,e.createElement("aside",{className:"ikatwi-sidebar"},e.createElement("div",{className:"sidebar-brand-box"},e.createElement(r,{href:"/account/dashboard",className:"brand-link"},e.createElement("div",{className:"brand-logo-frame"},e.createElement("img",{src:"/assets/images/logo.png",alt:"Logo IKATWI",className:"brand-logo-img"})),e.createElement("div",{className:"brand-meta"},e.createElement("div",{className:"brand-title-wrap"},e.createElement("span",{className:"brand-name"},"IKATWI"),e.createElement("span",{className:"brand-badge"},"PORTAL")),e.createElement("span",{className:"brand-tagline"},"Ikatan Terapis Wicara Indonesia")))),e.createElement("div",{className:"sidebar-user-card"},e.createElement("div",{className:"user-avatar-wrap"},e.createElement("div",{className:"user-avatar-circle"},N),e.createElement("span",{className:"user-status-dot",title:"Status Online"})),e.createElement("div",{className:"user-details"},e.createElement("span",{className:"user-fullname",title:(s==null?void 0:s.name)||"Anggota IKATWI"},(s==null?void 0:s.name)||"Anggota IKATWI"),e.createElement("div",{className:"user-meta-row"},e.createElement("span",{className:"user-role-label"},b),(s==null?void 0:s.no_anggota)&&e.createElement("span",{className:"user-id-badge"},s.no_anggota)))),e.createElement("nav",{className:"sidebar-nav-container"},e.createElement("div",{className:"nav-section"},e.createElement("div",{className:"nav-heading"},"MENU UTAMA"),e.createElement(r,{href:"/account/dashboard",className:t("/account/dashboard")},e.createElement("div",{className:"item-icon-box"},e.createElement("i",{className:"fa fa-th-large"})),e.createElement("span",{className:"item-label"},"Dashboard"))),(a(["categories.index"])||a(["dpw.index"])||a(["dpc.index"])||a(["wilayah.index"]))&&e.createElement("div",{className:"nav-section"},e.createElement("div",{className:"nav-heading"},"DATA MASTER"),a(["categories.index"])&&e.createElement(r,{href:"/account/categories",className:t("/account/categories")},e.createElement("div",{className:"item-icon-box"},e.createElement("i",{className:"fa fa-folder"})),e.createElement("span",{className:"item-label"},"Kategori")),a(["dpw.index"])&&e.createElement(r,{href:"/account/dpw",className:t("/account/dpw")},e.createElement("div",{className:"item-icon-box"},e.createElement("i",{className:"fa fa-landmark"})),e.createElement("span",{className:"item-label"},"Master DPW")),a(["dpc.index"])&&e.createElement(r,{href:"/account/dpc",className:t("/account/dpc")},e.createElement("div",{className:"item-icon-box"},e.createElement("i",{className:"fa fa-city"})),e.createElement("span",{className:"item-label"},"Master DPC")),a(["wilayah.index"])&&e.createElement(r,{href:"/account/wilayah",className:t("/account/wilayah")},e.createElement("div",{className:"item-icon-box"},e.createElement("i",{className:"fa fa-map-marked-alt"})),e.createElement("span",{className:"item-label"},"Wilayah DPW")),a(["wilayah.index"])&&e.createElement(r,{href:"/account/areadpc",className:t("/account/areadpc")},e.createElement("div",{className:"item-icon-box"},e.createElement("i",{className:"fa fa-map-signs"})),e.createElement("span",{className:"item-label"},"Wilayah DPC")),a(["videos.index"])&&e.createElement(r,{href:"/account/videos",className:t("/account/videos")},e.createElement("div",{className:"item-icon-box"},e.createElement("i",{className:"fa fa-play-circle"})),e.createElement("span",{className:"item-label"},"Video Manajemen"))),(a(["biodatas.index"])||a(["pengurus.index"])||a(["ekta.index"]))&&e.createElement("div",{className:"nav-section"},e.createElement("div",{className:"nav-heading"},"KEANGGOTAAN"),a(["biodatas.index"])&&e.createElement(r,{href:"/account/biodatas",className:t("/account/biodatas")},e.createElement("div",{className:"item-icon-box"},e.createElement("i",{className:"fa fa-id-card"})),e.createElement("span",{className:"item-label"},"Biodata Anggota")),a(["users.index"])&&e.createElement(r,{href:"/account/verifikasi-users",className:t("/account/verifikasi-users")},e.createElement("div",{className:"item-icon-box"},e.createElement("i",{className:"fa fa-user-check"})),e.createElement("span",{className:"item-label"},"Verifikasi Anggota Baru"),(i==null?void 0:i.pendingUsersCount)>0&&e.createElement("span",{className:"badge rounded-pill",style:{backgroundColor:"#ef4444",color:"#ffffff",fontSize:"0.65rem",fontWeight:700,padding:"0.15rem 0.45rem",boxShadow:"0 1px 2px rgba(239, 68, 68, 0.4)"}},i.pendingUsersCount)),a(["users.index"])&&e.createElement(r,{href:"/account/users?status_keaktifan=inactive",className:t("/account/users?status_keaktifan=inactive")},e.createElement("div",{className:"item-icon-box"},e.createElement("i",{className:"fa fa-user-shield text-emerald-400"})),e.createElement("span",{className:"item-label"},"Re-Registrasi Anggota"),(i==null?void 0:i.inactiveUsersCount)>0?e.createElement("span",{className:"badge rounded-pill",style:{backgroundColor:"#ef4444",color:"#ffffff",fontSize:"0.65rem",fontWeight:700,padding:"0.15rem 0.45rem",boxShadow:"0 1px 2px rgba(239, 68, 68, 0.4)"},title:`${i.inactiveUsersCount} anggota nonaktif dapat dire-registrasi`},i.inactiveUsersCount):e.createElement("span",{className:"badge rounded-pill",style:{backgroundColor:"#1e293b",color:"#10b981",fontSize:"0.65rem",fontWeight:700,padding:"0.15rem 0.45rem",border:"1px solid #059669"}},"SOP")),a(["pengurus.index"])&&e.createElement(r,{href:"/account/pengurus",className:t("/account/pengurus")},e.createElement("div",{className:"item-icon-box"},e.createElement("i",{className:"fa fa-users-cog"})),e.createElement("span",{className:"item-label"},"Struktur Pengurus")),a(["ekta.index"])&&e.createElement(r,{href:"/account/ekta",className:t("/account/ekta")},e.createElement("div",{className:"item-icon-box"},e.createElement("i",{className:"fa fa-address-card"})),e.createElement("span",{className:"item-label"},"E-KTA Digital")),a(["ekta.index"])&&e.createElement(r,{href:"/account/sig",className:t("/account/sig")},e.createElement("div",{className:"item-icon-box"},e.createElement("i",{className:"fa fa-certificate"})),e.createElement("span",{className:"item-label"},"SIG Keanggotaan")),a(["videousers.index"])&&e.createElement(r,{href:"/account/materi",className:t("/account/materi")},e.createElement("div",{className:"item-icon-box"},e.createElement("i",{className:"fa fa-film"})),e.createElement("span",{className:"item-label"},"Materi Pembelajaran")),a(["videousers.index"])&&e.createElement(r,{href:"/account/donasi",className:t("/account/donasi")},e.createElement("div",{className:"item-icon-box"},e.createElement("i",{className:"fa fa-hand-holding-heart"})),e.createElement("span",{className:"item-label"},"Program Donasi"))),(a(["tagihan.index"])||a(["transactions.index"])||c)&&e.createElement("div",{className:"nav-section"},e.createElement("div",{className:"nav-heading"},"KEUANGAN & IURAN"),a(["tagihan.index"])&&e.createElement(r,{href:"/account/tagihan",className:t("/account/tagihan")},e.createElement("div",{className:"item-icon-box"},e.createElement("i",{className:"fa fa-receipt"})),e.createElement("span",{className:"item-label"},"Pusat Tagihan & Iuran"),e.createElement("span",{className:"item-badge-new"},"Iuran")),a(["transactions.index"])&&e.createElement(r,{href:"/account/transactions",className:t("/account/transactions")},e.createElement("div",{className:"item-icon-box"},e.createElement("i",{className:"fa fa-history"})),e.createElement("span",{className:"item-label"},"Riwayat Transaksi")),c&&e.createElement(r,{href:"/account/monitoring-iuran",className:t("/account/monitoring-iuran")},e.createElement("div",{className:"item-icon-box"},e.createElement("i",{className:"fa fa-chart-line"})),e.createElement("span",{className:"item-label"},"Monitoring Iuran Anggota"),e.createElement("span",{className:"badge rounded-pill",style:{backgroundColor:"#ecfdf5",color:"#059669",fontSize:"0.65rem",fontWeight:700,border:"1px solid #a7f3d0"}},"Tahunan"))),(a(["products.index"])||a(["kegiatan.index"]))&&e.createElement("div",{className:"nav-section"},e.createElement("div",{className:"nav-heading"},"KEGIATAN & EVENT"),a(["products.index"])&&e.createElement(r,{href:"/account/products",className:t("/account/products")},e.createElement("div",{className:"item-icon-box"},e.createElement("i",{className:"fa fa-calendar-alt"})),e.createElement("span",{className:"item-label"},"Daftar Kegiatan")),a(["kegiatan.index"])&&e.createElement(r,{href:"/account/kegiatan",className:t("/account/kegiatan")},e.createElement("div",{className:"item-icon-box"},e.createElement("i",{className:"fa fa-tasks"})),e.createElement("span",{className:"item-label"},"Agenda Kegiatan"))),(a(["documents.index"])||a(["ejurnal.index"])||a(["pengajuan.index"])||a(["verifPengajuan.index"])||a(["verifPengajuanDpw.index"])||a(["verifPengajuanDpc.index"])||a(["arsips.index"]))&&e.createElement("div",{className:"nav-section"},e.createElement("div",{className:"nav-heading"},"DOKUMEN & MUTASI"),a(["documents.index"])&&e.createElement(r,{href:"/account/documents",className:t("/account/documents")},e.createElement("div",{className:"item-icon-box"},e.createElement("i",{className:"fa fa-file-alt"})),e.createElement("span",{className:"item-label"},"Dokumen Kelengkapan")),a(["ejurnal.index"])&&e.createElement(r,{href:"/account/ejurnal",className:t("/account/ejurnal")},e.createElement("div",{className:"item-icon-box"},e.createElement("i",{className:"fa fa-book-open"})),e.createElement("span",{className:"item-label"},"E-Jurnal IKATWI")),a(["pengajuan.index"])&&e.createElement(e.Fragment,null,e.createElement(r,{href:"/account/pengajuan",className:t("/account/pengajuan")},e.createElement("div",{className:"item-icon-box"},e.createElement("i",{className:"fa fa-paper-plane"})),e.createElement("span",{className:"item-label"},"Pengajuan Mutasi")),e.createElement(r,{href:"/account/print",className:t("/account/print")},e.createElement("div",{className:"item-icon-box"},e.createElement("i",{className:"fa fa-print"})),e.createElement("span",{className:"item-label"},"Pengajuan Print"))),(a(["verifPengajuan.index"])||a(["verifPengajuanDpw.index"])||a(["verifPengajuanDpc.index"]))&&e.createElement("div",{className:"sub-section-box"},e.createElement("div",{className:"sub-heading"},"VERIFIKASI MUTASI"),a(["verifPengajuan.index"])&&e.createElement(r,{href:"/account/verifPengajuan",className:t("/account/verifPengajuan")},e.createElement("div",{className:"item-icon-box"},e.createElement("i",{className:"fa fa-check-circle"})),e.createElement("span",{className:"item-label"},"Verifikasi Utama")),a(["verifPengajuanDpw.index"])&&e.createElement(r,{href:"/account/verifPengajuanDpw",className:t("/account/verifPengajuanDpw")},e.createElement("div",{className:"item-icon-box"},e.createElement("i",{className:"fa fa-check-double"})),e.createElement("span",{className:"item-label"},"Verifikasi DPW")),a(["verifPengajuanDpc.index"])&&e.createElement(r,{href:"/account/verifPengajuanDpc",className:t("/account/verifPengajuanDpc")},e.createElement("div",{className:"item-icon-box"},e.createElement("i",{className:"fa fa-clipboard-check"})),e.createElement("span",{className:"item-label"},"Verifikasi DPC")),a(["verifPengajuan.index"])&&e.createElement(r,{href:"/account/arsips",className:t("/account/arsips")},e.createElement("div",{className:"item-icon-box"},e.createElement("i",{className:"fa fa-archive"})),e.createElement("span",{className:"item-label"},"Arsip Pengajuan")))),(a(["sliders.index"])||a(["roles.index"])||a(["permissions.index"])||a(["users.index"]))&&e.createElement("div",{className:"nav-section"},e.createElement("div",{className:"nav-heading"},"PENGATURAN SISTEM"),a(["sliders.index"])&&e.createElement(r,{href:"/account/sliders",className:t("/account/sliders")},e.createElement("div",{className:"item-icon-box"},e.createElement("i",{className:"fa fa-images"})),e.createElement("span",{className:"item-label"},"Banner Slider")),a(["roles.index"])&&e.createElement(r,{href:"/account/roles",className:t("/account/roles")},e.createElement("div",{className:"item-icon-box"},e.createElement("i",{className:"fa fa-shield-alt"})),e.createElement("span",{className:"item-label"},"Peran & Wewenang")),a(["permissions.index"])&&e.createElement(r,{href:"/account/permissions",className:t("/account/permissions")},e.createElement("div",{className:"item-icon-box"},e.createElement("i",{className:"fa fa-key"})),e.createElement("span",{className:"item-label"},"Hak Akses")),a(["users.index"])&&e.createElement(r,{href:"/account/users",className:t("/account/users")},e.createElement("div",{className:"item-icon-box"},e.createElement("i",{className:"fa fa-user-cog"})),e.createElement("span",{className:"item-label"},"Manajemen User"))),e.createElement("div",{className:"nav-section"},e.createElement("div",{className:"nav-heading"},"PORTAL & AKUN"),e.createElement(r,{href:"/",className:t("/")},e.createElement("div",{className:"item-icon-box"},e.createElement("i",{className:"fa fa-globe"})),e.createElement("span",{className:"item-label"},"Website Utama")))),e.createElement("div",{className:"sidebar-footer-box"},e.createElement("button",{onClick:d,className:"sidebar-logout-btn"},e.createElement("i",{className:"fa fa-sign-out-alt logout-icon"}),e.createElement("span",{className:"logout-text"},"Keluar Sistem")),e.createElement("div",{className:"sidebar-version-tag"},e.createElement("span",null,"IKATWI PORTAL"),e.createElement("span",null,"\u2022"),e.createElement("span",null,"v2.5")))),e.createElement("style",null,`
                .ikatwi-sidebar {
                    display: flex;
                    flex-direction: column;
                    height: 100vh;
                    background-color: #0c1322;
                    color: #94a3b8;
                    border-right: 1px solid #1e293b;
                    font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
                    position: sticky;
                    top: 0;
                    user-select: none;
                }

                /* Brand Header */
                .sidebar-brand-box {
                    padding: 1.1rem 1.15rem;
                    background: linear-gradient(180deg, #0f172a 0%, #0c1322 100%);
                    border-bottom: 1px solid #1e293b;
                }

                .brand-link {
                    display: flex;
                    align-items: center;
                    gap: 0.75rem;
                    text-decoration: none;
                }

                .brand-logo-frame {
                    width: 40px;
                    height: 40px;
                    background: #ffffff;
                    border-radius: 10px;
                    padding: 3px;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.2);
                    border: 1px solid rgba(255, 255, 255, 0.15);
                    flex-shrink: 0;
                }

                .brand-logo-img {
                    width: 100%;
                    height: 100%;
                    object-fit: contain;
                }

                .brand-meta {
                    display: flex;
                    flex-direction: column;
                    min-width: 0;
                }

                .brand-title-wrap {
                    display: flex;
                    align-items: center;
                    gap: 0.45rem;
                }

                .brand-name {
                    font-size: 1.15rem;
                    font-weight: 800;
                    color: #ffffff;
                    letter-spacing: 0.05em;
                    line-height: 1.2;
                }

                .brand-badge {
                    font-size: 0.62rem;
                    font-weight: 700;
                    color: #059669;
                    background: #d1fae5;
                    padding: 0.1rem 0.4rem;
                    border-radius: 4px;
                    letter-spacing: 0.05em;
                }

                .brand-tagline {
                    font-size: 0.68rem;
                    color: #64748b;
                    font-weight: 500;
                    white-space: nowrap;
                    overflow: hidden;
                    text-overflow: ellipsis;
                }

                /* Member Profile Card in Sidebar */
                .sidebar-user-card {
                    margin: 0.85rem 0.85rem 0.35rem 0.85rem;
                    padding: 0.75rem 0.85rem;
                    background: rgba(255, 255, 255, 0.03);
                    border: 1px solid rgba(255, 255, 255, 0.07);
                    border-radius: 10px;
                    display: flex;
                    align-items: center;
                    gap: 0.7rem;
                }

                .user-avatar-wrap {
                    position: relative;
                    flex-shrink: 0;
                }

                .user-avatar-circle {
                    width: 34px;
                    height: 34px;
                    border-radius: 50%;
                    background: linear-gradient(135deg, #059669 0%, #10b981 100%);
                    color: #ffffff;
                    font-weight: 700;
                    font-size: 0.88rem;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
                }

                .user-status-dot {
                    position: absolute;
                    bottom: -1px;
                    right: -1px;
                    width: 9px;
                    height: 9px;
                    background-color: #10b981;
                    border: 2px solid #0c1322;
                    border-radius: 50%;
                }

                .user-details {
                    min-width: 0;
                    flex: 1;
                }

                .user-fullname {
                    display: block;
                    font-size: 0.82rem;
                    font-weight: 600;
                    color: #f1f5f9;
                    white-space: nowrap;
                    overflow: hidden;
                    text-overflow: ellipsis;
                    line-height: 1.25;
                }

                .user-meta-row {
                    display: flex;
                    align-items: center;
                    gap: 0.35rem;
                    margin-top: 0.15rem;
                }

                .user-role-label {
                    font-size: 0.68rem;
                    color: #10b981;
                    font-weight: 600;
                    text-transform: capitalize;
                }

                .user-id-badge {
                    font-size: 0.62rem;
                    color: #64748b;
                    font-family: monospace;
                    background: rgba(255, 255, 255, 0.05);
                    padding: 0 0.25rem;
                    border-radius: 3px;
                }

                /* Nav Container */
                .sidebar-nav-container {
                    flex: 1;
                    overflow-y: auto;
                    padding: 0.6rem 0.65rem 1.5rem 0.65rem;
                    scrollbar-width: thin;
                    scrollbar-color: #1e293b transparent;
                }

                .sidebar-nav-container::-webkit-scrollbar {
                    width: 4px;
                }

                .sidebar-nav-container::-webkit-scrollbar-track {
                    background: transparent;
                }

                .sidebar-nav-container::-webkit-scrollbar-thumb {
                    background: #1e293b;
                    border-radius: 4px;
                }

                .sidebar-nav-container::-webkit-scrollbar-thumb:hover {
                    background: #334155;
                }

                .nav-section {
                    margin-bottom: 1.1rem;
                }

                .nav-heading {
                    font-size: 0.65rem;
                    font-weight: 700;
                    letter-spacing: 0.08em;
                    color: #64748b;
                    padding: 0.4rem 0.75rem 0.3rem 0.75rem;
                    text-transform: uppercase;
                }

                /* Sub section for verifikasi */
                .sub-section-box {
                    margin-top: 0.35rem;
                    padding-top: 0.35rem;
                    border-top: 1px dashed rgba(255, 255, 255, 0.08);
                }

                .sub-heading {
                    font-size: 0.62rem;
                    font-weight: 700;
                    letter-spacing: 0.06em;
                    color: #475569;
                    padding: 0.3rem 0.75rem 0.25rem 0.75rem;
                    text-transform: uppercase;
                }

                /* Sidebar Item Link */
                .sidebar-item {
                    display: flex;
                    align-items: center;
                    gap: 0.65rem;
                    padding: 0.52rem 0.75rem;
                    border-radius: 8px;
                    color: #94a3b8;
                    text-decoration: none;
                    font-size: 0.83rem;
                    font-weight: 500;
                    transition: all 0.15s ease-in-out;
                    margin-bottom: 2px;
                    position: relative;
                }

                .sidebar-item:hover {
                    color: #f8fafc;
                    background-color: rgba(255, 255, 255, 0.05);
                    text-decoration: none;
                }

                .sidebar-item.active {
                    color: #ffffff;
                    background: linear-gradient(90deg, rgba(16, 185, 129, 0.15) 0%, rgba(16, 185, 129, 0.03) 100%);
                    border-left: 3px solid #10b981;
                    font-weight: 600;
                }

                .item-icon-box {
                    width: 20px;
                    height: 20px;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    font-size: 0.9rem;
                    color: #64748b;
                    flex-shrink: 0;
                    transition: color 0.15s ease-in-out;
                }

                .sidebar-item:hover .item-icon-box {
                    color: #cbd5e1;
                }

                .sidebar-item.active .item-icon-box {
                    color: #10b981;
                }

                .item-label {
                    flex: 1;
                    white-space: nowrap;
                    overflow: hidden;
                    text-overflow: ellipsis;
                }

                .item-badge-new {
                    font-size: 0.62rem;
                    font-weight: 700;
                    padding: 0.1rem 0.35rem;
                    border-radius: 4px;
                    background-color: rgba(16, 185, 129, 0.2);
                    color: #10b981;
                    border: 1px solid rgba(16, 185, 129, 0.3);
                }

                /* Sidebar Footer Box */
                .sidebar-footer-box {
                    padding: 0.85rem 0.85rem;
                    border-top: 1px solid #1e293b;
                    background-color: #090e1a;
                }

                .sidebar-logout-btn {
                    width: 100%;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    gap: 0.5rem;
                    padding: 0.55rem;
                    background: rgba(239, 68, 68, 0.08);
                    border: 1px solid rgba(239, 68, 68, 0.2);
                    border-radius: 8px;
                    color: #f87171;
                    font-size: 0.82rem;
                    font-weight: 600;
                    cursor: pointer;
                    transition: all 0.15s ease-in-out;
                }

                .sidebar-logout-btn:hover {
                    background: #dc2626;
                    border-color: #dc2626;
                    color: #ffffff;
                }

                .logout-icon {
                    font-size: 0.85rem;
                }

                .sidebar-version-tag {
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    gap: 0.4rem;
                    margin-top: 0.55rem;
                    font-size: 0.65rem;
                    color: #475569;
                    font-weight: 500;
                    letter-spacing: 0.04em;
                }
            `))}function Q({children:l}){var p,c,g,b,N,h,w,m,I,j,P;const{auth:n}=A().props,[i,d]=x.exports.useState(!1),o=y=>{y.preventDefault(),i?(document.body.classList.remove("sb-sidenav-toggled"),d(!1)):(document.body.classList.add("sb-sidenav-toggled"),d(!0))},t=async y=>{y.preventDefault(),T.Inertia.post("/logout")},s=(p=n==null?void 0:n.user)!=null&&p.name?n.user.name.charAt(0).toUpperCase():"A",f=((b=(g=(c=n==null?void 0:n.user)==null?void 0:c.roles)==null?void 0:g[0])==null?void 0:b.name)||((N=n==null?void 0:n.user)==null?void 0:N.status_anggota)||"Anggota",u=new Intl.DateTimeFormat("id-ID",{weekday:"long",day:"numeric",month:"long",year:"numeric"}).format(new Date);return e.createElement(e.Fragment,null,e.createElement("div",{className:"d-flex",id:"wrapper"},i&&e.createElement("div",{className:"sidebar-mobile-backdrop d-md-none",onClick:o,title:"Tutup Menu"}),e.createElement("div",{id:"sidebar-wrapper",className:"sidebar-container-col"},e.createElement(q,null)),e.createElement("div",{id:"page-content-wrapper",className:"content-container-col"},e.createElement("header",{className:"top-header-bar"},e.createElement("div",{className:"container-fluid p-0 d-flex justify-content-between align-items-center"},e.createElement("div",{className:"d-flex align-items-center gap-3"},e.createElement("button",{className:"header-toggle-btn",onClick:o,title:"Buka/Tutup Menu Sidebar",type:"button"},e.createElement("i",{className:"fa fa-bars"})),e.createElement("div",{className:"d-flex align-items-center gap-2"},e.createElement("div",{className:"d-flex flex-column"},e.createElement("div",{className:"d-flex align-items-center gap-2"},e.createElement("span",{className:"header-brand-title"},"Portal IKATWI"),e.createElement("span",{className:"header-status-badge"},e.createElement("span",{className:"status-indicator-dot"}),"Sistem Aktif")),e.createElement("span",{className:"header-date-text d-none d-md-block"},e.createElement("i",{className:"fa fa-calendar-alt me-1 text-muted"}),u)))),e.createElement("div",{className:"d-flex align-items-center gap-2 gap-sm-3"},e.createElement(r,{href:"/account/tagihan",className:"btn-quick-tagihan d-none d-sm-inline-flex",title:"Pusat Tagihan & Iuran"},e.createElement("i",{className:"fa fa-receipt text-emerald-600"}),e.createElement("span",null,"Tagihan & Iuran")),e.createElement(r,{href:"/",className:"btn-website-link d-none d-md-inline-flex",title:"Kunjungi Website Utama"},e.createElement("i",{className:"fa fa-globe"}),e.createElement("span",null,"Web IKATWI")),e.createElement("div",{className:"header-divider d-none d-sm-block"}),e.createElement(v,{title:e.createElement("div",{className:"user-profile-pill"},e.createElement("div",{className:"profile-avatar-box"},s),e.createElement("div",{className:"profile-text-wrap d-none d-sm-block"},e.createElement("div",{className:"profile-name-text",title:((h=n==null?void 0:n.user)==null?void 0:h.name)||"Anggota"},((w=n==null?void 0:n.user)==null?void 0:w.name)||"Anggota"),e.createElement("small",{className:"profile-role-text"},f)),e.createElement("i",{className:"fa fa-chevron-down profile-arrow-icon d-none d-sm-inline-block"})),id:"account-user-dropdown",className:"custom-user-dropdown",align:"end"},e.createElement("div",{className:"dropdown-user-header"},e.createElement("div",{className:"text-uppercase dropdown-label"},"Login Sebagai"),e.createElement("strong",{className:"dropdown-username",title:((m=n==null?void 0:n.user)==null?void 0:m.name)||"Anggota"},((I=n==null?void 0:n.user)==null?void 0:I.name)||"Anggota"),e.createElement("div",{className:"dropdown-user-id"},e.createElement("div",{className:"d-inline-flex align-items-center gap-1 px-2 py-1 rounded",style:{backgroundColor:"#f1f5f9",color:"#334155",fontSize:"0.72rem",fontWeight:600,fontFamily:"monospace",border:"1px solid #e2e8f0",marginTop:"4px"}},e.createElement("i",{className:"fa fa-id-card text-emerald-600 me-1",style:{fontSize:"0.75rem"}}),e.createElement("span",null,((j=n==null?void 0:n.user)==null?void 0:j.no_anggota)||((P=n==null?void 0:n.user)==null?void 0:P.email)||"ID Anggota")))),e.createElement(v.Item,{as:r,href:"/account/biodatas",className:"dropdown-nav-item"},e.createElement("div",{className:"dropdown-icon-frame",style:{backgroundColor:"#eff6ff",color:"#2563eb"}},e.createElement("i",{className:"fa fa-user-circle"})),e.createElement("div",null,e.createElement("div",{className:"fw-semibold text-dark"},"Profil Biodata"),e.createElement("small",{className:"text-muted"},"Kelola identitas anggota"))),e.createElement(v.Item,{as:r,href:"/account/tagihan",className:"dropdown-nav-item"},e.createElement("div",{className:"dropdown-icon-frame",style:{backgroundColor:"#ecfdf5",color:"#059669"}},e.createElement("i",{className:"fa fa-receipt"})),e.createElement("div",null,e.createElement("div",{className:"fw-semibold text-dark"},"Tagihan & Iuran"),e.createElement("small",{className:"text-muted"},"Cek & bayar iuran tahunan"))),e.createElement(v.Item,{as:r,href:"/account/ekta",className:"dropdown-nav-item"},e.createElement("div",{className:"dropdown-icon-frame",style:{backgroundColor:"#fffbeb",color:"#d97706"}},e.createElement("i",{className:"fa fa-id-card"})),e.createElement("div",null,e.createElement("div",{className:"fw-semibold text-dark"},"E-KTA Digital"),e.createElement("small",{className:"text-muted"},"Kartu tanda anggota resmi"))),e.createElement(v.Divider,{className:"my-1"}),e.createElement(v.Item,{onClick:t,className:"dropdown-nav-item text-danger"},e.createElement("div",{className:"dropdown-icon-frame",style:{backgroundColor:"#fef2f2",color:"#dc2626"}},e.createElement("i",{className:"fa fa-sign-out-alt"})),e.createElement("div",null,e.createElement("div",{className:"fw-bold text-danger"},"Keluar Sistem"),e.createElement("small",{className:"text-muted"},"Akhiri sesi portal"))))))),e.createElement("main",{className:"main-portal-content"},l),e.createElement("footer",{className:"portal-footer"},e.createElement("div",{className:"container-fluid d-flex flex-column flex-sm-row justify-content-between align-items-center gap-2"},e.createElement("span",null,"\xA9 ",new Date().getFullYear()," ",e.createElement("strong",null,"IKATWI")," (Ikatan Terapis Wicara Indonesia). All rights reserved."),e.createElement("span",{className:"text-muted",style:{fontSize:"0.75rem"}},"Sistem Informasi Keanggotaan Terpadu"))))),e.createElement("style",null,`
                /* Layout structural styles */
                .sidebar-container-col {
                    background-color: #0c1322;
                    width: 260px;
                    min-width: 260px;
                    z-index: 1050;
                    transition: all 0.25s ease-in-out;
                }

                .content-container-col {
                    background-color: #f8fafc;
                    min-height: 100vh;
                    display: flex;
                    flex-direction: column;
                    flex: 1;
                    min-width: 0;
                }

                /* Mobile Backdrop */
                .sidebar-mobile-backdrop {
                    position: fixed;
                    top: 0;
                    left: 0;
                    right: 0;
                    bottom: 0;
                    background: rgba(15, 23, 42, 0.6);
                    backdrop-filter: blur(2px);
                    z-index: 1040;
                }

                /* Top Navigation Bar */
                .top-header-bar {
                    background-color: #ffffff;
                    border-bottom: 1px solid #e2e8f0;
                    min-height: 64px;
                    position: sticky;
                    top: 0;
                    z-index: 1000;
                    padding: 0.6rem 1.25rem;
                    box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.03);
                }

                .header-toggle-btn {
                    width: 38px;
                    height: 38px;
                    border-radius: 9px;
                    background-color: #f8fafc;
                    border: 1px solid #e2e8f0;
                    color: #334155;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    font-size: 0.95rem;
                    cursor: pointer;
                    transition: all 0.15s ease-in-out;
                }

                .header-toggle-btn:hover {
                    background-color: #f1f5f9;
                    color: #0f172a;
                    border-color: #cbd5e1;
                }

                .header-brand-title {
                    font-size: 0.95rem;
                    font-weight: 700;
                    color: #0f172a;
                    letter-spacing: -0.01em;
                }

                .header-status-badge {
                    display: inline-flex;
                    align-items: center;
                    gap: 0.35rem;
                    background-color: #ecfdf5;
                    color: #047857;
                    border: 1px solid #a7f3d0;
                    border-radius: 9999px;
                    padding: 0.15rem 0.55rem;
                    font-size: 0.72rem;
                    font-weight: 600;
                }

                .status-indicator-dot {
                    width: 6px;
                    height: 6px;
                    border-radius: 50%;
                    background-color: #10b981;
                }

                .header-date-text {
                    font-size: 0.75rem;
                    color: #64748b;
                    font-weight: 500;
                    margin-top: 1px;
                }

                /* Quick Action Buttons */
                .btn-quick-tagihan {
                    display: inline-flex;
                    align-items: center;
                    gap: 0.45rem;
                    background-color: #f0fdf4;
                    border: 1px solid #bbf7d0;
                    color: #15803d;
                    font-size: 0.82rem;
                    font-weight: 600;
                    padding: 0.4rem 0.85rem;
                    border-radius: 8px;
                    text-decoration: none;
                    transition: all 0.15s ease-in-out;
                }

                .btn-quick-tagihan:hover {
                    background-color: #dcfce7;
                    color: #166534;
                    border-color: #86efac;
                }

                .btn-website-link {
                    display: inline-flex;
                    align-items: center;
                    gap: 0.45rem;
                    background-color: #f8fafc;
                    border: 1px solid #e2e8f0;
                    color: #475569;
                    font-size: 0.82rem;
                    font-weight: 500;
                    padding: 0.4rem 0.85rem;
                    border-radius: 8px;
                    text-decoration: none;
                    transition: all 0.15s ease-in-out;
                }

                .btn-website-link:hover {
                    background-color: #f1f5f9;
                    color: #0f172a;
                    border-color: #cbd5e1;
                }

                .header-divider {
                    width: 1px;
                    height: 24px;
                    background-color: #e2e8f0;
                }

                /* User Profile Pill */
                .user-profile-pill {
                    display: inline-flex;
                    align-items: center;
                    gap: 0.65rem;
                    padding: 0.25rem 0.5rem 0.25rem 0.25rem;
                    border-radius: 30px;
                    border: 1px solid transparent;
                    transition: all 0.15s ease-in-out;
                    cursor: pointer;
                }

                .user-profile-pill:hover {
                    background-color: #f8fafc;
                    border-color: #e2e8f0;
                }

                .profile-avatar-box {
                    width: 36px;
                    height: 36px;
                    border-radius: 50%;
                    background: linear-gradient(135deg, #059669 0%, #10b981 100%);
                    color: #ffffff;
                    font-weight: 700;
                    font-size: 0.9rem;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
                    border: 2px solid #ffffff;
                }

                .profile-text-wrap {
                    text-align: left;
                    line-height: 1.2;
                }

                .profile-name-text {
                    font-size: 0.86rem;
                    font-weight: 600;
                    color: #0f172a;
                    max-width: 180px;
                    white-space: nowrap;
                    overflow: hidden;
                    text-overflow: ellipsis;
                }

                .profile-role-text {
                    font-size: 0.72rem;
                    color: #64748b;
                    text-transform: capitalize;
                    display: block;
                }

                .profile-arrow-icon {
                    font-size: 0.68rem;
                    color: #64748b;
                    margin-left: 0.25rem;
                    transition: transform 0.2s ease;
                }

                /* Dropdown Custom Styling */
                .custom-user-dropdown .dropdown-toggle::after {
                    display: none !important;
                }

                .custom-user-dropdown .nav-link,
                .custom-user-dropdown .dropdown-toggle {
                    padding: 0 !important;
                    border: none !important;
                    background: transparent !important;
                    box-shadow: none !important;
                    text-decoration: none !important;
                }

                .custom-user-dropdown .dropdown-menu {
                    background-color: #ffffff !important;
                    border-radius: 12px;
                    box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1), 0 8px 10px -6px rgba(0, 0, 0, 0.05);
                    border: 1px solid #e2e8f0;
                    padding: 0.5rem;
                    min-width: 260px;
                    margin-top: 0.5rem !important;
                }

                .dropdown-user-header {
                    padding: 0.65rem 0.75rem 0.75rem 0.75rem;
                    border-bottom: 1px solid #f1f5f9;
                    margin-bottom: 0.35rem;
                }

                .dropdown-label {
                    font-size: 0.65rem;
                    font-weight: 700;
                    color: #94a3b8;
                    letter-spacing: 0.05em;
                }

                .dropdown-username {
                    font-size: 0.9rem;
                    color: #0f172a;
                    display: block;
                    white-space: nowrap;
                    overflow: hidden;
                    text-overflow: ellipsis;
                }

                .dropdown-user-id {
                    margin-top: 0.3rem;
                }

                .dropdown-nav-item {
                    display: flex;
                    align-items: center;
                    gap: 0.75rem;
                    padding: 0.55rem 0.75rem;
                    border-radius: 8px;
                    font-size: 0.84rem;
                    transition: all 0.15s ease-in-out;
                    text-decoration: none;
                }

                .dropdown-nav-item:hover {
                    background-color: #f8fafc;
                }

                .dropdown-icon-frame {
                    width: 32px;
                    height: 32px;
                    border-radius: 8px;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    font-size: 0.9rem;
                    flex-shrink: 0;
                }

                .main-portal-content {
                    padding: 1.25rem 1.5rem;
                    flex-grow: 1;
                }

                .portal-footer {
                    padding: 1rem 1.5rem;
                    background-color: #ffffff;
                    border-top: 1px solid #e2e8f0;
                    font-size: 0.8rem;
                    color: #64748b;
                }
            `))}export{Q as L,a as h};
