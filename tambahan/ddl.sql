CREATE OR REPLACE FUNCTION public.updated_at()
 RETURNS trigger
 LANGUAGE plpgsql
AS $function$
begin
	NEW.updated_at = now();
    RETURN NEW;   
END;
$function$
;


-- tabel public.koperasi
CREATE TABLE public.koperasi (
	id bigserial NOT NULL,
	user_id int8 NOT NULL,
	nik varchar(255) NULL,
	nama_lengkap varchar(255) NULL,
	alamat varchar(255) NULL,
	no_hp varchar(255) NULL,
	no_registrasi varchar(255) NULL,
	nama_koperasi varchar(255) NOT NULL,
	id_jenis_koperasi int8 NULL,
	usaha_koperasi varchar(255) NULL,
	nomor_badan_hukum varchar(255) NULL,
	tanggal_badan_hukum date NULL,
	nomor_badan_hukum_perubahan varchar(255) NULL,
	tanggal_badan_hukum_perubahan date NULL,
	nomor_pad varchar(255) NULL,
	tanggal_pad date NULL,
	nomor_izin_usaha varchar(255) NULL,
	tanggal_izin_usaha date NULL,
	nomor_induk_koperasi varchar(255) NULL,
	tanggal_nomor_induk_koperasi date NULL,
	nomor_izin_usaha_simpan_pinjam varchar(255) NULL,
	nomor_pokok_wajib_pajak varchar(255) NULL,
	tanggal_pelaksanaan_rat date NULL,
	alamat_kantor_operasi text NULL,
	rt varchar(10) NULL,
	rw varchar(10) NULL,
	id_provinsi int8 NULL,
	id_kabupaten int8 NULL,
	id_kecamatan int8 NULL,
	id_kelurahan int8 NULL,
	kode_pos varchar(20) NULL,
	no_telepon varchar(50) NULL,
	link_website varchar(255) NULL,
	email varchar(255) NULL,
	id_status_kantor int8 NULL,
	nama_ketua_pengurus varchar(255) NULL,
	no_telp_ketua_pengurus varchar(255) NULL,
	nama_ketua_pengawas varchar(255) NULL,
	no_telp_ketua_pengawas varchar(255) NULL,
	nama_sekretaris_pengurus varchar(255) NULL,
	nama_bendahara_pengurus varchar(255) NULL,
	nama_ketua_dewan_pengawas_syariah varchar(255) NULL,
	nama_anggota_pengawas jsonb NULL,
	nama_anggota_dewan_pengawas jsonb NULL,
	foto_kantor varchar(255) NULL,
	tahun_berdiri int4 NULL,
	logo_path varchar(255) NULL,
	status_verifikasi varchar(20) DEFAULT 'pending'::character varying NULL,
	verified_by int8 NULL,
	verified_at timestamp NULL,
	created_by int8 NULL,
	updated_by int8 NULL,
	created_at timestamp DEFAULT now() NULL,
	updated_at timestamp DEFAULT now() NULL,
	password_encrypted text NULL,
	deleted_at timestamptz NULL,
	deleted_by int8 NULL,
	CONSTRAINT koperasi_nik_key UNIQUE (nik),
	CONSTRAINT koperasi_pkey PRIMARY KEY (id)
);
CREATE INDEX idx_koperasi_jenis_koperasi ON public.koperasi USING btree (id_jenis_koperasi);
CREATE INDEX idx_koperasi_nama ON public.koperasi USING btree (nama_koperasi);
CREATE INDEX idx_koperasi_status_kantor ON public.koperasi USING btree (id_status_kantor);
CREATE INDEX idx_koperasi_status_verifikasi ON public.koperasi USING btree (status_verifikasi);
CREATE INDEX idx_koperasi_user_id ON public.koperasi USING btree (user_id);

-- Table Triggers

create trigger trg_koperasi_updated_at before
update
    on
    public.koperasi for each row execute function public.updated_at();