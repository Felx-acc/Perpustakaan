--
-- PostgreSQL database dump
--


-- Dumped from database version 18.6
-- Dumped by pg_dump version 18.6

SET statement_timeout = 0;
SET lock_timeout = 0;
SET idle_in_transaction_session_timeout = 0;
SET transaction_timeout = 0;
SET client_encoding = 'UTF8';
SET standard_conforming_strings = on;
SELECT pg_catalog.set_config('search_path', '', false);
SET check_function_bodies = false;
SET xmloption = content;
SET client_min_messages = warning;
SET row_security = off;

SET default_tablespace = '';

SET default_table_access_method = heap;

--
-- Name: anggota; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.anggota (
    id_anggota character(4) NOT NULL,
    nama_anggota character varying(50) NOT NULL,
    contact_anggota character varying(13) NOT NULL,
    CONSTRAINT anggota_id_anggota_check CHECK ((id_anggota ~ '^A[0-9]{3}$'::text))
);


--
-- Name: buku; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.buku (
    id_buku character(4) NOT NULL,
    judul character varying(100) NOT NULL,
    id_kategori character(5) NOT NULL,
    tahun_terbit integer,
    stok integer NOT NULL,
    CONSTRAINT buku_id_buku_check CHECK ((id_buku ~ '^B[0-9]{3}$'::text))
);


--
-- Name: denda; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.denda (
    id_denda character(4) NOT NULL,
    id_anggota character(4) NOT NULL,
    tanggal date DEFAULT CURRENT_DATE NOT NULL,
    nominal integer NOT NULL,
    CONSTRAINT denda_id_denda_check CHECK ((id_denda ~ '^D[0-9]{3}$'::text))
);


--
-- Name: kategoribuku; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.kategoribuku (
    id_kategori character(5) NOT NULL,
    kategori_buku character varying(50) NOT NULL,
    CONSTRAINT kategoribuku_id_kategori_check CHECK ((id_kategori ~ '^KB[0-9]{3}$'::text))
);


--
-- Name: peminjaman; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.peminjaman (
    id_pinjam character(4) NOT NULL,
    id_anggota character(4) NOT NULL,
    id_buku character(4) NOT NULL,
    id_petugas character(4) NOT NULL,
    tgl_pinjam date DEFAULT CURRENT_DATE NOT NULL,
    tgl_kembali date DEFAULT (CURRENT_DATE + '3 days'::interval) NOT NULL,
    jumlah integer NOT NULL,
    CONSTRAINT peminjaman_id_pinjam_check CHECK ((id_pinjam ~ '^P[0-9]{3}$'::text))
);


--
-- Name: petugas; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.petugas (
    id_petugas character(4) NOT NULL,
    nama_petugas character varying(50) NOT NULL,
    contact_petugas character varying(13) NOT NULL,
    CONSTRAINT petugas_id_petugas_check CHECK ((id_petugas ~ '^P[0-9]{3}$'::text))
);


--
-- Data for Name: anggota; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.anggota (id_anggota, nama_anggota, contact_anggota) FROM stdin;
A001	Andi	081111111111
A002	Budi	082222222222
A003	Caca	083333333333
A004	Deni	084444444444
A005	Eka	085555555555
A006	Fajar	081234567890
\.


--
-- Data for Name: buku; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.buku (id_buku, judul, id_kategori, tahun_terbit, stok) FROM stdin;
B001	Laskar Pelangi	KB001	2005	5
B002	Bumi	KB001	2014	4
B003	Algoritma dan Pemrograman	KB002	2021	6
B004	Dasar-Dasar Basis Data	KB002	2022	5
B005	Pemrograman Java	KB002	2023	4
\.


--
-- Data for Name: denda; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.denda (id_denda, id_anggota, tanggal, nominal) FROM stdin;
D001	A002	2026-10-06	5000
D002	A004	2026-10-06	10000
D003	A005	2026-10-06	5000
D004	A001	2026-10-06	15000
D005	A003	2026-10-06	20000
\.


--
-- Data for Name: kategoribuku; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.kategoribuku (id_kategori, kategori_buku) FROM stdin;
KB001	Fiksi
KB002	Teknologi
KB003	Pendidikan
KB004	Sejarah
KB005	Bisnis
\.


--
-- Data for Name: peminjaman; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.peminjaman (id_pinjam, id_anggota, id_buku, id_petugas, tgl_pinjam, tgl_kembali, jumlah) FROM stdin;
\.


--
-- Data for Name: petugas; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.petugas (id_petugas, nama_petugas, contact_petugas) FROM stdin;
P001	Siti	081234567890
P002	Rina	080987654321
P003	Doni	085432109876
P004	Agus	080135792468
P005	Ida	081122334455
\.


--
-- Name: anggota anggota_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.anggota
    ADD CONSTRAINT anggota_pkey PRIMARY KEY (id_anggota);


--
-- Name: buku buku_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.buku
    ADD CONSTRAINT buku_pkey PRIMARY KEY (id_buku);


--
-- Name: denda denda_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.denda
    ADD CONSTRAINT denda_pkey PRIMARY KEY (id_denda);


--
-- Name: kategoribuku kategoribuku_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.kategoribuku
    ADD CONSTRAINT kategoribuku_pkey PRIMARY KEY (id_kategori);


--
-- Name: peminjaman peminjaman_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.peminjaman
    ADD CONSTRAINT peminjaman_pkey PRIMARY KEY (id_pinjam);


--
-- Name: petugas petugas_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.petugas
    ADD CONSTRAINT petugas_pkey PRIMARY KEY (id_petugas);


--
-- Name: buku fk_buku_kategori; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.buku
    ADD CONSTRAINT fk_buku_kategori FOREIGN KEY (id_kategori) REFERENCES public.kategoribuku(id_kategori);


--
-- Name: denda fk_denda_anggota; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.denda
    ADD CONSTRAINT fk_denda_anggota FOREIGN KEY (id_anggota) REFERENCES public.anggota(id_anggota);


--
-- Name: peminjaman fk_peminjaman_anggota; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.peminjaman
    ADD CONSTRAINT fk_peminjaman_anggota FOREIGN KEY (id_anggota) REFERENCES public.anggota(id_anggota);


--
-- Name: peminjaman fk_peminjaman_buku; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.peminjaman
    ADD CONSTRAINT fk_peminjaman_buku FOREIGN KEY (id_buku) REFERENCES public.buku(id_buku);


--
-- Name: peminjaman fk_peminjaman_petugas; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.peminjaman
    ADD CONSTRAINT fk_peminjaman_petugas FOREIGN KEY (id_petugas) REFERENCES public.petugas(id_petugas);


--
-- PostgreSQL database dump complete
--


