--
-- PostgreSQL database dump
--

\restrict jlF4kVuwcZOhylscxzhuCNo4O2sLec52YeknjQrX9fk5A2r9CGDazMmNj6JeOti

-- Dumped from database version 16.11
-- Dumped by pg_dump version 16.11

SET statement_timeout = 0;
SET lock_timeout = 0;
SET idle_in_transaction_session_timeout = 0;
SET client_encoding = 'UTF8';
SET standard_conforming_strings = on;
SELECT pg_catalog.set_config('search_path', '', false);
SET check_function_bodies = false;
SET xmloption = content;
SET client_min_messages = warning;
SET row_security = off;

ALTER TABLE IF EXISTS ONLY public.warehouse_stocks DROP CONSTRAINT IF EXISTS warehouse_stocks_warehouse_id_foreign;
ALTER TABLE IF EXISTS ONLY public.warehouse_stocks DROP CONSTRAINT IF EXISTS warehouse_stocks_product_id_foreign;
ALTER TABLE IF EXISTS ONLY public.vehicles DROP CONSTRAINT IF EXISTS vehicles_customer_id_foreign;
ALTER TABLE IF EXISTS ONLY public.transactions DROP CONSTRAINT IF EXISTS transactions_user_id_foreign;
ALTER TABLE IF EXISTS ONLY public.transactions DROP CONSTRAINT IF EXISTS transactions_customer_id_foreign;
ALTER TABLE IF EXISTS ONLY public.transaction_items DROP CONSTRAINT IF EXISTS transaction_items_transaction_id_foreign;
ALTER TABLE IF EXISTS ONLY public.transaction_items DROP CONSTRAINT IF EXISTS transaction_items_product_id_foreign;
ALTER TABLE IF EXISTS ONLY public.transaction_items DROP CONSTRAINT IF EXISTS transaction_items_executor_id_foreign;
ALTER TABLE IF EXISTS ONLY public.stock_receipts DROP CONSTRAINT IF EXISTS stock_receipts_warehouse_id_foreign;
ALTER TABLE IF EXISTS ONLY public.stock_receipts DROP CONSTRAINT IF EXISTS stock_receipts_supplier_id_foreign;
ALTER TABLE IF EXISTS ONLY public.stock_receipts DROP CONSTRAINT IF EXISTS stock_receipts_created_by_foreign;
ALTER TABLE IF EXISTS ONLY public.stock_receipt_items DROP CONSTRAINT IF EXISTS stock_receipt_items_stock_receipt_id_foreign;
ALTER TABLE IF EXISTS ONLY public.stock_receipt_items DROP CONSTRAINT IF EXISTS stock_receipt_items_product_id_foreign;
ALTER TABLE IF EXISTS ONLY public.stock_ledgers DROP CONSTRAINT IF EXISTS stock_ledgers_warehouse_id_foreign;
ALTER TABLE IF EXISTS ONLY public.stock_ledgers DROP CONSTRAINT IF EXISTS stock_ledgers_user_id_foreign;
ALTER TABLE IF EXISTS ONLY public.stock_ledgers DROP CONSTRAINT IF EXISTS stock_ledgers_product_id_foreign;
ALTER TABLE IF EXISTS ONLY public.stock_checks DROP CONSTRAINT IF EXISTS stock_checks_user_id_foreign;
ALTER TABLE IF EXISTS ONLY public.stock_checks DROP CONSTRAINT IF EXISTS stock_checks_product_id_foreign;
ALTER TABLE IF EXISTS ONLY public.stock_audit_locks DROP CONSTRAINT IF EXISTS stock_audit_locks_locked_by_foreign;
ALTER TABLE IF EXISTS ONLY public.service_orders DROP CONSTRAINT IF EXISTS service_orders_vehicle_id_foreign;
ALTER TABLE IF EXISTS ONLY public.service_orders DROP CONSTRAINT IF EXISTS service_orders_user_id_foreign;
ALTER TABLE IF EXISTS ONLY public.service_orders DROP CONSTRAINT IF EXISTS service_orders_technician_id_foreign;
ALTER TABLE IF EXISTS ONLY public.service_orders DROP CONSTRAINT IF EXISTS service_orders_customer_id_foreign;
ALTER TABLE IF EXISTS ONLY public.service_order_services DROP CONSTRAINT IF EXISTS service_order_services_technician_id_foreign;
ALTER TABLE IF EXISTS ONLY public.service_order_services DROP CONSTRAINT IF EXISTS service_order_services_service_order_id_foreign;
ALTER TABLE IF EXISTS ONLY public.service_order_items DROP CONSTRAINT IF EXISTS service_order_items_service_order_id_foreign;
ALTER TABLE IF EXISTS ONLY public.service_order_items DROP CONSTRAINT IF EXISTS service_order_items_product_id_foreign;
ALTER TABLE IF EXISTS ONLY public.products DROP CONSTRAINT IF EXISTS products_unit_id_foreign;
ALTER TABLE IF EXISTS ONLY public.products DROP CONSTRAINT IF EXISTS products_supplier_id_foreign;
ALTER TABLE IF EXISTS ONLY public.products DROP CONSTRAINT IF EXISTS products_category_id_foreign;
ALTER TABLE IF EXISTS ONLY public.products DROP CONSTRAINT IF EXISTS products_brand_id_foreign;
ALTER TABLE IF EXISTS ONLY public.journal_entries DROP CONSTRAINT IF EXISTS journal_entries_transaction_id_foreign;
ALTER TABLE IF EXISTS ONLY public.journal_entries DROP CONSTRAINT IF EXISTS journal_entries_account_id_foreign;
ALTER TABLE IF EXISTS ONLY public.inventory_logs DROP CONSTRAINT IF EXISTS inventory_logs_user_id_foreign;
ALTER TABLE IF EXISTS ONLY public.inventory_logs DROP CONSTRAINT IF EXISTS inventory_logs_product_id_foreign;
ALTER TABLE IF EXISTS ONLY public.closing_periods DROP CONSTRAINT IF EXISTS closing_periods_closed_by_foreign;
DROP INDEX IF EXISTS public.warehouse_stocks_product_id_warehouse_id_index;
DROP INDEX IF EXISTS public.transactions_type_created_at_index;
DROP INDEX IF EXISTS public.transactions_invoice_code_index;
DROP INDEX IF EXISTS public.transactions_customer_id_type_period_index;
DROP INDEX IF EXISTS public.transactions_customer_id_created_at_index;
DROP INDEX IF EXISTS public.transactions_created_at_index;
DROP INDEX IF EXISTS public.stock_receipts_receipt_date_index;
DROP INDEX IF EXISTS public.stock_ledgers_reference_type_reference_id_index;
DROP INDEX IF EXISTS public.stock_ledgers_product_warehouse_index;
DROP INDEX IF EXISTS public.stock_ledgers_product_id_warehouse_id_index;
DROP INDEX IF EXISTS public.stock_ledgers_created_at_index;
DROP INDEX IF EXISTS public.sessions_user_id_index;
DROP INDEX IF EXISTS public.sessions_last_activity_index;
DROP INDEX IF EXISTS public.products_sku_index;
DROP INDEX IF EXISTS public.products_part_number_index;
DROP INDEX IF EXISTS public.products_name_index;
DROP INDEX IF EXISTS public.products_is_active_type_index;
DROP INDEX IF EXISTS public.products_barcode_index;
DROP INDEX IF EXISTS public.notifications_notifiable_type_notifiable_id_index;
DROP INDEX IF EXISTS public.journal_entries_account_id_entry_date_index;
DROP INDEX IF EXISTS public.jobs_queue_index;
DROP INDEX IF EXISTS public.inventory_logs_product_created_index;
ALTER TABLE IF EXISTS ONLY public.warehouses DROP CONSTRAINT IF EXISTS warehouses_pkey;
ALTER TABLE IF EXISTS ONLY public.warehouses DROP CONSTRAINT IF EXISTS warehouses_code_unique;
ALTER TABLE IF EXISTS ONLY public.warehouse_stocks DROP CONSTRAINT IF EXISTS warehouse_stocks_warehouse_id_product_id_unique;
ALTER TABLE IF EXISTS ONLY public.warehouse_stocks DROP CONSTRAINT IF EXISTS warehouse_stocks_pkey;
ALTER TABLE IF EXISTS ONLY public.vehicles DROP CONSTRAINT IF EXISTS vehicles_pkey;
ALTER TABLE IF EXISTS ONLY public.users DROP CONSTRAINT IF EXISTS users_pkey;
ALTER TABLE IF EXISTS ONLY public.users DROP CONSTRAINT IF EXISTS users_email_unique;
ALTER TABLE IF EXISTS ONLY public.units DROP CONSTRAINT IF EXISTS units_pkey;
ALTER TABLE IF EXISTS ONLY public.transactions DROP CONSTRAINT IF EXISTS transactions_pkey;
ALTER TABLE IF EXISTS ONLY public.transactions DROP CONSTRAINT IF EXISTS transactions_invoice_code_unique;
ALTER TABLE IF EXISTS ONLY public.transaction_items DROP CONSTRAINT IF EXISTS transaction_items_pkey;
ALTER TABLE IF EXISTS ONLY public.technicians DROP CONSTRAINT IF EXISTS technicians_pkey;
ALTER TABLE IF EXISTS ONLY public.suppliers DROP CONSTRAINT IF EXISTS suppliers_pkey;
ALTER TABLE IF EXISTS ONLY public.stock_receipts DROP CONSTRAINT IF EXISTS stock_receipts_pkey;
ALTER TABLE IF EXISTS ONLY public.stock_receipts DROP CONSTRAINT IF EXISTS stock_receipts_document_number_unique;
ALTER TABLE IF EXISTS ONLY public.stock_receipt_items DROP CONSTRAINT IF EXISTS stock_receipt_items_pkey;
ALTER TABLE IF EXISTS ONLY public.stock_ledgers DROP CONSTRAINT IF EXISTS stock_ledgers_pkey;
ALTER TABLE IF EXISTS ONLY public.stock_checks DROP CONSTRAINT IF EXISTS stock_checks_pkey;
ALTER TABLE IF EXISTS ONLY public.stock_audit_locks DROP CONSTRAINT IF EXISTS stock_audit_locks_pkey;
ALTER TABLE IF EXISTS ONLY public.stock_audit_locks DROP CONSTRAINT IF EXISTS stock_audit_locks_period_name_unique;
ALTER TABLE IF EXISTS ONLY public.sessions DROP CONSTRAINT IF EXISTS sessions_pkey;
ALTER TABLE IF EXISTS ONLY public.service_orders DROP CONSTRAINT IF EXISTS service_orders_pkey;
ALTER TABLE IF EXISTS ONLY public.service_orders DROP CONSTRAINT IF EXISTS service_orders_invoice_code_unique;
ALTER TABLE IF EXISTS ONLY public.service_order_services DROP CONSTRAINT IF EXISTS service_order_services_pkey;
ALTER TABLE IF EXISTS ONLY public.service_order_items DROP CONSTRAINT IF EXISTS service_order_items_pkey;
ALTER TABLE IF EXISTS ONLY public.products DROP CONSTRAINT IF EXISTS products_sku_unique;
ALTER TABLE IF EXISTS ONLY public.products DROP CONSTRAINT IF EXISTS products_pkey;
ALTER TABLE IF EXISTS ONLY public.password_reset_tokens DROP CONSTRAINT IF EXISTS password_reset_tokens_pkey;
ALTER TABLE IF EXISTS ONLY public.notifications DROP CONSTRAINT IF EXISTS notifications_pkey;
ALTER TABLE IF EXISTS ONLY public.migrations DROP CONSTRAINT IF EXISTS migrations_pkey;
ALTER TABLE IF EXISTS ONLY public.journal_entries DROP CONSTRAINT IF EXISTS journal_entries_pkey;
ALTER TABLE IF EXISTS ONLY public.jobs DROP CONSTRAINT IF EXISTS jobs_pkey;
ALTER TABLE IF EXISTS ONLY public.job_batches DROP CONSTRAINT IF EXISTS job_batches_pkey;
ALTER TABLE IF EXISTS ONLY public.inventory_logs DROP CONSTRAINT IF EXISTS inventory_logs_pkey;
ALTER TABLE IF EXISTS ONLY public.failed_jobs DROP CONSTRAINT IF EXISTS failed_jobs_uuid_unique;
ALTER TABLE IF EXISTS ONLY public.failed_jobs DROP CONSTRAINT IF EXISTS failed_jobs_pkey;
ALTER TABLE IF EXISTS ONLY public.expense_categories DROP CONSTRAINT IF EXISTS expense_categories_pkey;
ALTER TABLE IF EXISTS ONLY public.expense_categories DROP CONSTRAINT IF EXISTS expense_categories_name_unique;
ALTER TABLE IF EXISTS ONLY public.customers DROP CONSTRAINT IF EXISTS customers_pkey;
ALTER TABLE IF EXISTS ONLY public.closing_periods DROP CONSTRAINT IF EXISTS closing_periods_pkey;
ALTER TABLE IF EXISTS ONLY public.closing_periods DROP CONSTRAINT IF EXISTS closing_periods_month_year_unique;
ALTER TABLE IF EXISTS ONLY public.categories DROP CONSTRAINT IF EXISTS categories_pkey;
ALTER TABLE IF EXISTS ONLY public.categories DROP CONSTRAINT IF EXISTS categories_name_unique;
ALTER TABLE IF EXISTS ONLY public.cache DROP CONSTRAINT IF EXISTS cache_pkey;
ALTER TABLE IF EXISTS ONLY public.cache_locks DROP CONSTRAINT IF EXISTS cache_locks_pkey;
ALTER TABLE IF EXISTS ONLY public.brands DROP CONSTRAINT IF EXISTS brands_pkey;
ALTER TABLE IF EXISTS ONLY public.brands DROP CONSTRAINT IF EXISTS brands_name_unique;
ALTER TABLE IF EXISTS ONLY public.brands DROP CONSTRAINT IF EXISTS brands_code_unique;
ALTER TABLE IF EXISTS ONLY public.accounts DROP CONSTRAINT IF EXISTS accounts_pkey;
ALTER TABLE IF EXISTS ONLY public.accounts DROP CONSTRAINT IF EXISTS accounts_code_unique;
ALTER TABLE IF EXISTS public.warehouses ALTER COLUMN id DROP DEFAULT;
ALTER TABLE IF EXISTS public.warehouse_stocks ALTER COLUMN id DROP DEFAULT;
ALTER TABLE IF EXISTS public.vehicles ALTER COLUMN id DROP DEFAULT;
ALTER TABLE IF EXISTS public.users ALTER COLUMN id DROP DEFAULT;
ALTER TABLE IF EXISTS public.units ALTER COLUMN id DROP DEFAULT;
ALTER TABLE IF EXISTS public.transactions ALTER COLUMN id DROP DEFAULT;
ALTER TABLE IF EXISTS public.transaction_items ALTER COLUMN id DROP DEFAULT;
ALTER TABLE IF EXISTS public.technicians ALTER COLUMN id DROP DEFAULT;
ALTER TABLE IF EXISTS public.suppliers ALTER COLUMN id DROP DEFAULT;
ALTER TABLE IF EXISTS public.stock_receipts ALTER COLUMN id DROP DEFAULT;
ALTER TABLE IF EXISTS public.stock_receipt_items ALTER COLUMN id DROP DEFAULT;
ALTER TABLE IF EXISTS public.stock_ledgers ALTER COLUMN id DROP DEFAULT;
ALTER TABLE IF EXISTS public.stock_checks ALTER COLUMN id DROP DEFAULT;
ALTER TABLE IF EXISTS public.stock_audit_locks ALTER COLUMN id DROP DEFAULT;
ALTER TABLE IF EXISTS public.service_orders ALTER COLUMN id DROP DEFAULT;
ALTER TABLE IF EXISTS public.service_order_services ALTER COLUMN id DROP DEFAULT;
ALTER TABLE IF EXISTS public.service_order_items ALTER COLUMN id DROP DEFAULT;
ALTER TABLE IF EXISTS public.products ALTER COLUMN id DROP DEFAULT;
ALTER TABLE IF EXISTS public.migrations ALTER COLUMN id DROP DEFAULT;
ALTER TABLE IF EXISTS public.journal_entries ALTER COLUMN id DROP DEFAULT;
ALTER TABLE IF EXISTS public.jobs ALTER COLUMN id DROP DEFAULT;
ALTER TABLE IF EXISTS public.inventory_logs ALTER COLUMN id DROP DEFAULT;
ALTER TABLE IF EXISTS public.failed_jobs ALTER COLUMN id DROP DEFAULT;
ALTER TABLE IF EXISTS public.expense_categories ALTER COLUMN id DROP DEFAULT;
ALTER TABLE IF EXISTS public.customers ALTER COLUMN id DROP DEFAULT;
ALTER TABLE IF EXISTS public.closing_periods ALTER COLUMN id DROP DEFAULT;
ALTER TABLE IF EXISTS public.categories ALTER COLUMN id DROP DEFAULT;
ALTER TABLE IF EXISTS public.brands ALTER COLUMN id DROP DEFAULT;
ALTER TABLE IF EXISTS public.accounts ALTER COLUMN id DROP DEFAULT;
DROP SEQUENCE IF EXISTS public.warehouses_id_seq;
DROP TABLE IF EXISTS public.warehouses;
DROP SEQUENCE IF EXISTS public.warehouse_stocks_id_seq;
DROP TABLE IF EXISTS public.warehouse_stocks;
DROP SEQUENCE IF EXISTS public.vehicles_id_seq;
DROP TABLE IF EXISTS public.vehicles;
DROP SEQUENCE IF EXISTS public.users_id_seq;
DROP TABLE IF EXISTS public.users;
DROP SEQUENCE IF EXISTS public.units_id_seq;
DROP TABLE IF EXISTS public.units;
DROP SEQUENCE IF EXISTS public.transactions_id_seq;
DROP TABLE IF EXISTS public.transactions;
DROP SEQUENCE IF EXISTS public.transaction_items_id_seq;
DROP TABLE IF EXISTS public.transaction_items;
DROP SEQUENCE IF EXISTS public.technicians_id_seq;
DROP TABLE IF EXISTS public.technicians;
DROP SEQUENCE IF EXISTS public.suppliers_id_seq;
DROP TABLE IF EXISTS public.suppliers;
DROP SEQUENCE IF EXISTS public.stock_receipts_id_seq;
DROP TABLE IF EXISTS public.stock_receipts;
DROP SEQUENCE IF EXISTS public.stock_receipt_items_id_seq;
DROP TABLE IF EXISTS public.stock_receipt_items;
DROP SEQUENCE IF EXISTS public.stock_ledgers_id_seq;
DROP TABLE IF EXISTS public.stock_ledgers;
DROP SEQUENCE IF EXISTS public.stock_checks_id_seq;
DROP TABLE IF EXISTS public.stock_checks;
DROP SEQUENCE IF EXISTS public.stock_audit_locks_id_seq;
DROP TABLE IF EXISTS public.stock_audit_locks;
DROP TABLE IF EXISTS public.sessions;
DROP SEQUENCE IF EXISTS public.service_orders_id_seq;
DROP TABLE IF EXISTS public.service_orders;
DROP SEQUENCE IF EXISTS public.service_order_services_id_seq;
DROP TABLE IF EXISTS public.service_order_services;
DROP SEQUENCE IF EXISTS public.service_order_items_id_seq;
DROP TABLE IF EXISTS public.service_order_items;
DROP SEQUENCE IF EXISTS public.products_id_seq;
DROP TABLE IF EXISTS public.products;
DROP TABLE IF EXISTS public.password_reset_tokens;
DROP TABLE IF EXISTS public.notifications;
DROP SEQUENCE IF EXISTS public.migrations_id_seq;
DROP TABLE IF EXISTS public.migrations;
DROP SEQUENCE IF EXISTS public.journal_entries_id_seq;
DROP TABLE IF EXISTS public.journal_entries;
DROP SEQUENCE IF EXISTS public.jobs_id_seq;
DROP TABLE IF EXISTS public.jobs;
DROP TABLE IF EXISTS public.job_batches;
DROP SEQUENCE IF EXISTS public.inventory_logs_id_seq;
DROP TABLE IF EXISTS public.inventory_logs;
DROP SEQUENCE IF EXISTS public.failed_jobs_id_seq;
DROP TABLE IF EXISTS public.failed_jobs;
DROP SEQUENCE IF EXISTS public.expense_categories_id_seq;
DROP TABLE IF EXISTS public.expense_categories;
DROP SEQUENCE IF EXISTS public.customers_id_seq;
DROP TABLE IF EXISTS public.customers;
DROP SEQUENCE IF EXISTS public.closing_periods_id_seq;
DROP TABLE IF EXISTS public.closing_periods;
DROP SEQUENCE IF EXISTS public.categories_id_seq;
DROP TABLE IF EXISTS public.categories;
DROP TABLE IF EXISTS public.cache_locks;
DROP TABLE IF EXISTS public.cache;
DROP SEQUENCE IF EXISTS public.brands_id_seq;
DROP TABLE IF EXISTS public.brands;
DROP SEQUENCE IF EXISTS public.accounts_id_seq;
DROP TABLE IF EXISTS public.accounts;
SET default_tablespace = '';

SET default_table_access_method = heap;

--
-- Name: accounts; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.accounts (
    id bigint NOT NULL,
    code character varying(255) NOT NULL,
    name character varying(255) NOT NULL,
    type character varying(255) NOT NULL,
    normal_balance character varying(255) NOT NULL,
    is_system boolean DEFAULT false NOT NULL,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    CONSTRAINT accounts_normal_balance_check CHECK (((normal_balance)::text = ANY ((ARRAY['DEBIT'::character varying, 'CREDIT'::character varying])::text[]))),
    CONSTRAINT accounts_type_check CHECK (((type)::text = ANY ((ARRAY['ASSET'::character varying, 'LIABILITY'::character varying, 'EQUITY'::character varying, 'REVENUE'::character varying, 'EXPENSE'::character varying])::text[])))
);


--
-- Name: accounts_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.accounts_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: accounts_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.accounts_id_seq OWNED BY public.accounts.id;


--
-- Name: brands; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.brands (
    id bigint NOT NULL,
    name character varying(255) NOT NULL,
    slug character varying(255),
    code character varying(255),
    description text,
    logo_path character varying(255),
    is_active boolean DEFAULT true NOT NULL,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


--
-- Name: brands_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.brands_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: brands_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.brands_id_seq OWNED BY public.brands.id;


--
-- Name: cache; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.cache (
    key character varying(255) NOT NULL,
    value text NOT NULL,
    expiration integer NOT NULL
);


--
-- Name: cache_locks; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.cache_locks (
    key character varying(255) NOT NULL,
    owner character varying(255) NOT NULL,
    expiration integer NOT NULL
);


--
-- Name: categories; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.categories (
    id bigint NOT NULL,
    name character varying(255) NOT NULL,
    slug character varying(255),
    description text,
    is_active boolean DEFAULT true NOT NULL,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


--
-- Name: categories_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.categories_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: categories_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.categories_id_seq OWNED BY public.categories.id;


--
-- Name: closing_periods; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.closing_periods (
    id bigint NOT NULL,
    month integer NOT NULL,
    year integer NOT NULL,
    period_name character varying(255) NOT NULL,
    is_closed boolean DEFAULT true NOT NULL,
    closed_by bigint NOT NULL,
    closed_at timestamp(0) without time zone NOT NULL,
    notes text,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


--
-- Name: closing_periods_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.closing_periods_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: closing_periods_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.closing_periods_id_seq OWNED BY public.closing_periods.id;


--
-- Name: customers; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.customers (
    id bigint NOT NULL,
    name character varying(255) NOT NULL,
    phone character varying(255),
    email character varying(255),
    address text,
    is_active boolean DEFAULT true NOT NULL,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


--
-- Name: customers_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.customers_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: customers_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.customers_id_seq OWNED BY public.customers.id;


--
-- Name: expense_categories; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.expense_categories (
    id bigint NOT NULL,
    name character varying(255) NOT NULL,
    description text,
    is_active boolean DEFAULT true NOT NULL,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


--
-- Name: expense_categories_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.expense_categories_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: expense_categories_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.expense_categories_id_seq OWNED BY public.expense_categories.id;


--
-- Name: failed_jobs; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.failed_jobs (
    id bigint NOT NULL,
    uuid character varying(255) NOT NULL,
    connection text NOT NULL,
    queue text NOT NULL,
    payload text NOT NULL,
    exception text NOT NULL,
    failed_at timestamp(0) without time zone DEFAULT CURRENT_TIMESTAMP NOT NULL
);


--
-- Name: failed_jobs_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.failed_jobs_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: failed_jobs_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.failed_jobs_id_seq OWNED BY public.failed_jobs.id;


--
-- Name: inventory_logs; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.inventory_logs (
    id bigint NOT NULL,
    product_id bigint NOT NULL,
    user_id bigint NOT NULL,
    type character varying(255) NOT NULL,
    qty_change integer NOT NULL,
    stock_before integer NOT NULL,
    stock_after integer NOT NULL,
    note text,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    CONSTRAINT inventory_logs_type_check CHECK (((type)::text = ANY ((ARRAY['initial'::character varying, 'adjustment'::character varying, 'purchase'::character varying, 'sale'::character varying, 'return'::character varying, 'damage'::character varying])::text[])))
);


--
-- Name: inventory_logs_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.inventory_logs_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: inventory_logs_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.inventory_logs_id_seq OWNED BY public.inventory_logs.id;


--
-- Name: job_batches; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.job_batches (
    id character varying(255) NOT NULL,
    name character varying(255) NOT NULL,
    total_jobs integer NOT NULL,
    pending_jobs integer NOT NULL,
    failed_jobs integer NOT NULL,
    failed_job_ids text NOT NULL,
    options text,
    cancelled_at integer,
    created_at integer NOT NULL,
    finished_at integer
);


--
-- Name: jobs; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.jobs (
    id bigint NOT NULL,
    queue character varying(255) NOT NULL,
    payload text NOT NULL,
    attempts smallint NOT NULL,
    reserved_at integer,
    available_at integer NOT NULL,
    created_at integer NOT NULL
);


--
-- Name: jobs_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.jobs_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: jobs_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.jobs_id_seq OWNED BY public.jobs.id;


--
-- Name: journal_entries; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.journal_entries (
    id bigint NOT NULL,
    transaction_id bigint NOT NULL,
    account_id bigint NOT NULL,
    type character varying(255) NOT NULL,
    amount numeric(15,2) NOT NULL,
    entry_date date NOT NULL,
    description text,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    CONSTRAINT journal_entries_type_check CHECK (((type)::text = ANY ((ARRAY['DEBIT'::character varying, 'CREDIT'::character varying])::text[])))
);


--
-- Name: journal_entries_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.journal_entries_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: journal_entries_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.journal_entries_id_seq OWNED BY public.journal_entries.id;


--
-- Name: migrations; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.migrations (
    id integer NOT NULL,
    migration character varying(255) NOT NULL,
    batch integer NOT NULL
);


--
-- Name: migrations_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.migrations_id_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: migrations_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.migrations_id_seq OWNED BY public.migrations.id;


--
-- Name: notifications; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.notifications (
    id uuid NOT NULL,
    type character varying(255) NOT NULL,
    notifiable_type character varying(255) NOT NULL,
    notifiable_id bigint NOT NULL,
    data text NOT NULL,
    read_at timestamp(0) without time zone,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


--
-- Name: password_reset_tokens; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.password_reset_tokens (
    email character varying(255) NOT NULL,
    token character varying(255) NOT NULL,
    created_at timestamp(0) without time zone
);


--
-- Name: products; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.products (
    id bigint NOT NULL,
    category_id bigint NOT NULL,
    unit_id bigint NOT NULL,
    supplier_id bigint,
    name character varying(255) NOT NULL,
    sku character varying(255) NOT NULL,
    price_capital numeric(15,2) DEFAULT '0'::numeric NOT NULL,
    price_selling numeric(15,2) DEFAULT '0'::numeric NOT NULL,
    stock_current integer DEFAULT 0 NOT NULL,
    stock_min_alert integer DEFAULT 5 NOT NULL,
    ownership_type character varying(255) DEFAULT 'owned'::character varying NOT NULL,
    is_active boolean DEFAULT true NOT NULL,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    type character varying(255) DEFAULT 'GOODS'::character varying NOT NULL,
    image_path character varying(255),
    commission_fee numeric(15,2) DEFAULT '0'::numeric NOT NULL,
    current_value numeric(15,2),
    depreciation_rate numeric(5,2) DEFAULT '0'::numeric NOT NULL,
    last_depreciation_date date,
    brand_id bigint,
    barcode character varying(255),
    part_number character varying(255),
    stock_max integer,
    description text,
    CONSTRAINT products_ownership_type_check CHECK (((ownership_type)::text = ANY ((ARRAY['owned'::character varying, 'consignment'::character varying])::text[]))),
    CONSTRAINT products_type_check CHECK (((type)::text = ANY ((ARRAY['GOODS'::character varying, 'FOOD'::character varying, 'SERVICE'::character varying, 'ASSET'::character varying])::text[])))
);


--
-- Name: COLUMN products.current_value; Type: COMMENT; Schema: public; Owner: -
--

COMMENT ON COLUMN public.products.current_value IS 'Nilai buku aset saat ini setelah penyusutan';


--
-- Name: COLUMN products.depreciation_rate; Type: COMMENT; Schema: public; Owner: -
--

COMMENT ON COLUMN public.products.depreciation_rate IS 'Tarif penyusutan tahunan dalam persen (%)';


--
-- Name: COLUMN products.stock_max; Type: COMMENT; Schema: public; Owner: -
--

COMMENT ON COLUMN public.products.stock_max IS 'Stok maksimum PRD';


--
-- Name: products_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.products_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: products_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.products_id_seq OWNED BY public.products.id;


--
-- Name: service_order_items; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.service_order_items (
    id bigint NOT NULL,
    service_order_id bigint NOT NULL,
    product_id bigint,
    item_name character varying(255) NOT NULL,
    quantity integer DEFAULT 1 NOT NULL,
    price numeric(15,2) DEFAULT '0'::numeric NOT NULL,
    subtotal numeric(15,2) DEFAULT '0'::numeric NOT NULL,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


--
-- Name: service_order_items_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.service_order_items_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: service_order_items_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.service_order_items_id_seq OWNED BY public.service_order_items.id;


--
-- Name: service_order_services; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.service_order_services (
    id bigint NOT NULL,
    service_order_id bigint NOT NULL,
    technician_id bigint,
    service_name character varying(255) NOT NULL,
    cost numeric(15,2) DEFAULT '0'::numeric NOT NULL,
    commission_amount numeric(15,2) DEFAULT '0'::numeric NOT NULL,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


--
-- Name: service_order_services_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.service_order_services_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: service_order_services_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.service_order_services_id_seq OWNED BY public.service_order_services.id;


--
-- Name: service_orders; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.service_orders (
    id bigint NOT NULL,
    invoice_code character varying(255) NOT NULL,
    customer_id bigint NOT NULL,
    vehicle_id bigint NOT NULL,
    user_id bigint NOT NULL,
    technician_id bigint,
    complaint text NOT NULL,
    diagnosis text,
    estimated_cost numeric(15,2) DEFAULT '0'::numeric NOT NULL,
    parts_cost numeric(15,2) DEFAULT '0'::numeric NOT NULL,
    service_cost numeric(15,2) DEFAULT '0'::numeric NOT NULL,
    discount numeric(15,2) DEFAULT '0'::numeric NOT NULL,
    final_amount numeric(15,2) DEFAULT '0'::numeric NOT NULL,
    status character varying(255) DEFAULT 'PENDING'::character varying NOT NULL,
    payment_method character varying(255) DEFAULT 'CASH'::character varying NOT NULL,
    payment_status character varying(255) DEFAULT 'UNPAID'::character varying NOT NULL,
    started_at timestamp(0) without time zone,
    completed_at timestamp(0) without time zone,
    delivered_at timestamp(0) without time zone,
    notes text,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    CONSTRAINT service_orders_payment_method_check CHECK (((payment_method)::text = ANY ((ARRAY['CASH'::character varying, 'TRANSFER'::character varying, 'DEBT'::character varying, 'QRIS'::character varying])::text[]))),
    CONSTRAINT service_orders_payment_status_check CHECK (((payment_status)::text = ANY ((ARRAY['UNPAID'::character varying, 'PAID'::character varying])::text[]))),
    CONSTRAINT service_orders_status_check CHECK (((status)::text = ANY ((ARRAY['PENDING'::character varying, 'IN_PROGRESS'::character varying, 'WAITING_PARTS'::character varying, 'COMPLETED'::character varying, 'DELIVERED'::character varying])::text[])))
);


--
-- Name: service_orders_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.service_orders_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: service_orders_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.service_orders_id_seq OWNED BY public.service_orders.id;


--
-- Name: sessions; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.sessions (
    id character varying(255) NOT NULL,
    user_id bigint,
    ip_address character varying(45),
    user_agent text,
    payload text NOT NULL,
    last_activity integer NOT NULL
);


--
-- Name: stock_audit_locks; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.stock_audit_locks (
    id bigint NOT NULL,
    period_name character varying(255) NOT NULL,
    is_locked boolean DEFAULT false NOT NULL,
    locked_by bigint,
    locked_at timestamp(0) without time zone,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


--
-- Name: stock_audit_locks_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.stock_audit_locks_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: stock_audit_locks_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.stock_audit_locks_id_seq OWNED BY public.stock_audit_locks.id;


--
-- Name: stock_checks; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.stock_checks (
    id bigint NOT NULL,
    product_id bigint NOT NULL,
    user_id bigint NOT NULL,
    check_date date NOT NULL,
    period_name character varying(255) NOT NULL,
    system_qty integer NOT NULL,
    physical_qty integer NOT NULL,
    variance integer NOT NULL,
    notes text,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


--
-- Name: stock_checks_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.stock_checks_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: stock_checks_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.stock_checks_id_seq OWNED BY public.stock_checks.id;


--
-- Name: stock_ledgers; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.stock_ledgers (
    id bigint NOT NULL,
    product_id bigint NOT NULL,
    warehouse_id bigint NOT NULL,
    user_id bigint,
    type character varying(255) DEFAULT 'PURCHASE'::character varying NOT NULL,
    reference_type character varying(255),
    reference_id bigint,
    qty_in integer DEFAULT 0 NOT NULL,
    qty_out integer DEFAULT 0 NOT NULL,
    balance integer DEFAULT 0 NOT NULL,
    notes text,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    CONSTRAINT stock_ledgers_type_check CHECK (((type)::text = ANY ((ARRAY['OPENING'::character varying, 'PURCHASE'::character varying, 'SALE'::character varying, 'SALE_RETURN'::character varying, 'ADJUSTMENT_IN'::character varying, 'ADJUSTMENT_OUT'::character varying, 'TRANSFER_IN'::character varying, 'TRANSFER_OUT'::character varying, 'INITIAL'::character varying, 'DAMAGE'::character varying, 'RETURN'::character varying])::text[])))
);


--
-- Name: stock_ledgers_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.stock_ledgers_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: stock_ledgers_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.stock_ledgers_id_seq OWNED BY public.stock_ledgers.id;


--
-- Name: stock_receipt_items; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.stock_receipt_items (
    id bigint NOT NULL,
    stock_receipt_id bigint NOT NULL,
    product_id bigint NOT NULL,
    qty integer NOT NULL,
    price_buy numeric(15,2) DEFAULT '0'::numeric NOT NULL,
    subtotal numeric(15,2) DEFAULT '0'::numeric NOT NULL,
    notes text,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


--
-- Name: stock_receipt_items_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.stock_receipt_items_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: stock_receipt_items_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.stock_receipt_items_id_seq OWNED BY public.stock_receipt_items.id;


--
-- Name: stock_receipts; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.stock_receipts (
    id bigint NOT NULL,
    document_number character varying(255) NOT NULL,
    warehouse_id bigint NOT NULL,
    receipt_date date NOT NULL,
    supplier_name character varying(255),
    supplier_id bigint,
    notes text,
    status character varying(255) DEFAULT 'POSTED'::character varying NOT NULL,
    created_by bigint,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    CONSTRAINT stock_receipts_status_check CHECK (((status)::text = ANY ((ARRAY['DRAFT'::character varying, 'POSTED'::character varying, 'CANCELLED'::character varying])::text[])))
);


--
-- Name: stock_receipts_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.stock_receipts_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: stock_receipts_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.stock_receipts_id_seq OWNED BY public.stock_receipts.id;


--
-- Name: suppliers; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.suppliers (
    id bigint NOT NULL,
    name character varying(255) NOT NULL,
    contact_person character varying(255),
    phone character varying(255),
    address text,
    is_active boolean DEFAULT true NOT NULL,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


--
-- Name: suppliers_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.suppliers_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: suppliers_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.suppliers_id_seq OWNED BY public.suppliers.id;


--
-- Name: technicians; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.technicians (
    id bigint NOT NULL,
    name character varying(255) NOT NULL,
    phone character varying(255),
    specialization character varying(255),
    commission_rate numeric(5,2) DEFAULT '0'::numeric NOT NULL,
    is_active boolean DEFAULT true NOT NULL,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


--
-- Name: technicians_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.technicians_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: technicians_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.technicians_id_seq OWNED BY public.technicians.id;


--
-- Name: transaction_items; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.transaction_items (
    id bigint NOT NULL,
    transaction_id bigint NOT NULL,
    product_id bigint,
    item_name character varying(255) NOT NULL,
    quantity integer NOT NULL,
    price numeric(15,2) NOT NULL,
    subtotal numeric(15,2) NOT NULL,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    executor_id bigint,
    commission_amount numeric(15,2) DEFAULT '0'::numeric NOT NULL
);


--
-- Name: transaction_items_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.transaction_items_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: transaction_items_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.transaction_items_id_seq OWNED BY public.transaction_items.id;


--
-- Name: transactions; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.transactions (
    id bigint NOT NULL,
    invoice_code character varying(255) NOT NULL,
    customer_id bigint,
    user_id bigint NOT NULL,
    type character varying(255) NOT NULL,
    payment_method character varying(255) DEFAULT 'CASH'::character varying NOT NULL,
    status character varying(255) DEFAULT 'PAID'::character varying NOT NULL,
    total_amount numeric(15,2) NOT NULL,
    discount numeric(15,2) DEFAULT '0'::numeric NOT NULL,
    final_amount numeric(15,2) NOT NULL,
    notes text,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    period date,
    CONSTRAINT transactions_payment_method_check CHECK (((payment_method)::text = ANY ((ARRAY['CASH'::character varying, 'TRANSFER'::character varying, 'POTONG_GAJI'::character varying, 'DEBT'::character varying, 'QRIS'::character varying, 'VOUCHER'::character varying, 'OTHER'::character varying])::text[]))),
    CONSTRAINT transactions_status_check CHECK (((status)::text = ANY ((ARRAY['PAID'::character varying, 'PENDING'::character varying, 'CANCELLED'::character varying, 'UNPAID'::character varying])::text[]))),
    CONSTRAINT transactions_type_check CHECK (((type)::text = ANY ((ARRAY['STORE_SALE'::character varying, 'CANTEEN_SALE'::character varying, 'LOAN_PAYMENT'::character varying, 'SERVICE_FEE'::character varying, 'SAVING_DEPOSIT'::character varying, 'SAVING_WITHDRAWAL'::character varying, 'EXPENSE'::character varying, 'LOAN_DISBURSEMENT'::character varying, 'STORE_PURCHASE'::character varying, 'CANTEEN_PURCHASE'::character varying, 'INITIAL_STOCK'::character varying, 'STOCK_DAMAGE'::character varying, 'INVENTORY_ADJUSTMENT'::character varying, 'RENTAL_REVENUE'::character varying, 'ASSET_DEPRECIATION'::character varying, 'VOUCHER_ISSUANCE'::character varying, 'VOUCHER_EXPIRY'::character varying, 'PURCHASE_RETURN'::character varying, 'OPENING_BALANCE'::character varying])::text[])))
);


--
-- Name: transactions_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.transactions_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: transactions_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.transactions_id_seq OWNED BY public.transactions.id;


--
-- Name: units; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.units (
    id bigint NOT NULL,
    name character varying(255) NOT NULL,
    abbreviation character varying(255) NOT NULL,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


--
-- Name: units_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.units_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: units_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.units_id_seq OWNED BY public.units.id;


--
-- Name: users; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.users (
    id bigint NOT NULL,
    name character varying(255) NOT NULL,
    email character varying(255) NOT NULL,
    email_verified_at timestamp(0) without time zone,
    password character varying(255) NOT NULL,
    role character varying(255) DEFAULT 'member'::character varying NOT NULL,
    is_active boolean DEFAULT true NOT NULL,
    remember_token character varying(100),
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    two_factor_secret text,
    two_factor_recovery_codes text,
    two_factor_confirmed_at timestamp(0) without time zone
);


--
-- Name: users_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.users_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: users_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.users_id_seq OWNED BY public.users.id;


--
-- Name: vehicles; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.vehicles (
    id bigint NOT NULL,
    customer_id bigint NOT NULL,
    brand character varying(255) NOT NULL,
    type character varying(255) NOT NULL,
    year character varying(255),
    plate_number character varying(255),
    color character varying(255),
    engine_number character varying(255),
    chassis_number character varying(255),
    notes text,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


--
-- Name: vehicles_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.vehicles_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: vehicles_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.vehicles_id_seq OWNED BY public.vehicles.id;


--
-- Name: warehouse_stocks; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.warehouse_stocks (
    id bigint NOT NULL,
    warehouse_id bigint NOT NULL,
    product_id bigint NOT NULL,
    qty integer DEFAULT 0 NOT NULL,
    reserved_qty integer DEFAULT 0 NOT NULL,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


--
-- Name: warehouse_stocks_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.warehouse_stocks_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: warehouse_stocks_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.warehouse_stocks_id_seq OWNED BY public.warehouse_stocks.id;


--
-- Name: warehouses; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.warehouses (
    id bigint NOT NULL,
    code character varying(255) NOT NULL,
    name character varying(255) NOT NULL,
    slug character varying(255),
    address text,
    phone character varying(255),
    pic_name character varying(255),
    is_active boolean DEFAULT true NOT NULL,
    is_default boolean DEFAULT false NOT NULL,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


--
-- Name: warehouses_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.warehouses_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: warehouses_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.warehouses_id_seq OWNED BY public.warehouses.id;


--
-- Name: accounts id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.accounts ALTER COLUMN id SET DEFAULT nextval('public.accounts_id_seq'::regclass);


--
-- Name: brands id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.brands ALTER COLUMN id SET DEFAULT nextval('public.brands_id_seq'::regclass);


--
-- Name: categories id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.categories ALTER COLUMN id SET DEFAULT nextval('public.categories_id_seq'::regclass);


--
-- Name: closing_periods id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.closing_periods ALTER COLUMN id SET DEFAULT nextval('public.closing_periods_id_seq'::regclass);


--
-- Name: customers id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.customers ALTER COLUMN id SET DEFAULT nextval('public.customers_id_seq'::regclass);


--
-- Name: expense_categories id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.expense_categories ALTER COLUMN id SET DEFAULT nextval('public.expense_categories_id_seq'::regclass);


--
-- Name: failed_jobs id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.failed_jobs ALTER COLUMN id SET DEFAULT nextval('public.failed_jobs_id_seq'::regclass);


--
-- Name: inventory_logs id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.inventory_logs ALTER COLUMN id SET DEFAULT nextval('public.inventory_logs_id_seq'::regclass);


--
-- Name: jobs id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.jobs ALTER COLUMN id SET DEFAULT nextval('public.jobs_id_seq'::regclass);


--
-- Name: journal_entries id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.journal_entries ALTER COLUMN id SET DEFAULT nextval('public.journal_entries_id_seq'::regclass);


--
-- Name: migrations id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.migrations ALTER COLUMN id SET DEFAULT nextval('public.migrations_id_seq'::regclass);


--
-- Name: products id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.products ALTER COLUMN id SET DEFAULT nextval('public.products_id_seq'::regclass);


--
-- Name: service_order_items id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.service_order_items ALTER COLUMN id SET DEFAULT nextval('public.service_order_items_id_seq'::regclass);


--
-- Name: service_order_services id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.service_order_services ALTER COLUMN id SET DEFAULT nextval('public.service_order_services_id_seq'::regclass);


--
-- Name: service_orders id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.service_orders ALTER COLUMN id SET DEFAULT nextval('public.service_orders_id_seq'::regclass);


--
-- Name: stock_audit_locks id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.stock_audit_locks ALTER COLUMN id SET DEFAULT nextval('public.stock_audit_locks_id_seq'::regclass);


--
-- Name: stock_checks id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.stock_checks ALTER COLUMN id SET DEFAULT nextval('public.stock_checks_id_seq'::regclass);


--
-- Name: stock_ledgers id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.stock_ledgers ALTER COLUMN id SET DEFAULT nextval('public.stock_ledgers_id_seq'::regclass);


--
-- Name: stock_receipt_items id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.stock_receipt_items ALTER COLUMN id SET DEFAULT nextval('public.stock_receipt_items_id_seq'::regclass);


--
-- Name: stock_receipts id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.stock_receipts ALTER COLUMN id SET DEFAULT nextval('public.stock_receipts_id_seq'::regclass);


--
-- Name: suppliers id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.suppliers ALTER COLUMN id SET DEFAULT nextval('public.suppliers_id_seq'::regclass);


--
-- Name: technicians id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.technicians ALTER COLUMN id SET DEFAULT nextval('public.technicians_id_seq'::regclass);


--
-- Name: transaction_items id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.transaction_items ALTER COLUMN id SET DEFAULT nextval('public.transaction_items_id_seq'::regclass);


--
-- Name: transactions id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.transactions ALTER COLUMN id SET DEFAULT nextval('public.transactions_id_seq'::regclass);


--
-- Name: units id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.units ALTER COLUMN id SET DEFAULT nextval('public.units_id_seq'::regclass);


--
-- Name: users id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.users ALTER COLUMN id SET DEFAULT nextval('public.users_id_seq'::regclass);


--
-- Name: vehicles id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.vehicles ALTER COLUMN id SET DEFAULT nextval('public.vehicles_id_seq'::regclass);


--
-- Name: warehouse_stocks id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.warehouse_stocks ALTER COLUMN id SET DEFAULT nextval('public.warehouse_stocks_id_seq'::regclass);


--
-- Name: warehouses id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.warehouses ALTER COLUMN id SET DEFAULT nextval('public.warehouses_id_seq'::regclass);


--
-- Data for Name: accounts; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.accounts (id, code, name, type, normal_balance, is_system, created_at, updated_at) FROM stdin;
\.


--
-- Data for Name: brands; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.brands (id, name, slug, code, description, logo_path, is_active, created_at, updated_at) FROM stdin;
1	Toyota	toyota	BRD-GCJ3	\N	\N	t	2026-08-24 13:12:38	2026-08-24 13:12:38
2	Honda	honda	BRD-V3H8	\N	\N	t	2026-08-24 13:12:38	2026-08-24 13:12:38
3	Yamaha	yamaha	BRD-LZX9	\N	\N	t	2026-08-24 13:12:38	2026-08-24 13:12:38
4	Suzuki	suzuki	BRD-GFZI	\N	\N	t	2026-08-24 13:12:38	2026-08-24 13:12:38
5	Mitsubishi	mitsubishi	BRD-R5RK	\N	\N	t	2026-08-24 13:12:38	2026-08-24 13:12:38
6	AHM Honda	ahm-honda	BRD-HONDA	\N	\N	t	2026-08-24 14:00:50	2026-08-24 14:00:50
7	Yamaha Genuine	yamaha-genuine	BRD-YAMAHA	\N	\N	t	2026-08-24 14:00:50	2026-08-24 14:00:50
\.


--
-- Data for Name: cache; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.cache (key, value, expiration) FROM stdin;
\.


--
-- Data for Name: cache_locks; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.cache_locks (key, owner, expiration) FROM stdin;
\.


--
-- Data for Name: categories; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.categories (id, name, slug, description, is_active, created_at, updated_at) FROM stdin;
1	Mesin	mesin	\N	t	2026-08-24 09:55:31	2026-08-24 09:55:31
2	Kaki-kaki	kaki-kaki	\N	t	2026-08-24 09:55:31	2026-08-24 09:55:31
3	Body & Paint	body-paint	\N	t	2026-08-24 09:55:31	2026-08-24 09:55:31
4	Kelistrikan	kelistrikan	\N	t	2026-08-24 09:55:31	2026-08-24 09:55:31
5	Rem & Bearing	rem-bearing	\N	t	2026-08-24 09:55:31	2026-08-24 09:55:31
6	Gear & Transmisi	gear-transmisi	\N	t	2026-08-24 09:55:31	2026-08-24 09:55:31
7	Filter & Oli	filter-oli	\N	t	2026-08-24 09:55:31	2026-08-24 09:55:31
8	Ban & Velg	ban-velg	\N	t	2026-08-24 09:55:31	2026-08-24 09:55:31
9	Aksesoris	aksesoris	\N	t	2026-08-24 09:55:31	2026-08-24 09:55:31
10	Lainnya	lainnya	\N	t	2026-08-24 09:55:31	2026-08-24 09:55:31
11	Oli Mesin	oli-mesin	\N	t	2026-08-24 14:00:50	2026-08-24 14:00:50
12	Kampas Rem	kampas-rem	\N	t	2026-08-24 14:00:50	2026-08-24 14:00:50
\.


--
-- Data for Name: closing_periods; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.closing_periods (id, month, year, period_name, is_closed, closed_by, closed_at, notes, created_at, updated_at) FROM stdin;
\.


--
-- Data for Name: customers; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.customers (id, name, phone, email, address, is_active, created_at, updated_at) FROM stdin;
1	Pelanggan Umum	08222222222	\N	Alamat Pelanggan	t	2026-08-24 09:55:31	2026-08-24 09:55:31
2	Lintang Mardhiyah S.Sos	0341 2033 883	zulfa.lestari@example.net	Psr. Bambon No. 209, Bekasi 50441, Jateng	t	2026-08-24 10:58:30	2026-08-24 10:58:30
3	Ani Widya Puspasari	(+62) 280 0484 5267	luthfi39@example.com	Psr. Warga No. 45, Palangka Raya 64954, NTT	t	2026-08-24 10:58:30	2026-08-24 10:58:30
4	Bella Kuswandari S.Pd	0824 5192 586	hakim.baktiono@example.net	Gg. B.Agam 1 No. 593, Tangerang 34202, DKI	t	2026-08-24 10:58:30	2026-08-24 10:58:30
5	Oliva Kania Nuraini S.Farm	0768 7763 460	ika83@example.org	Gg. Rajawali Timur No. 899, Medan 55393, Kaltim	t	2026-08-24 10:58:30	2026-08-24 10:58:30
6	Indah Nurdiyanti	(+62) 25 5789 7686	carub40@example.net	Ds. Bakau Griya Utama No. 615, Bandar Lampung 72967, Jateng	t	2026-08-24 10:58:30	2026-08-24 10:58:30
7	Nadia Halima Hassanah	(+62) 790 2939 972	farah.mandasari@example.net	Kpg. Sampangan No. 793, Tegal 95066, Babel	t	2026-08-24 10:58:30	2026-08-24 10:58:30
8	Malika Novitasari M.Kom.	0598 3192 082	oliva37@example.org	Jln. Cikapayang No. 562, Jambi 50472, Kaltim	t	2026-08-24 10:58:30	2026-08-24 10:58:30
9	Amelia Eva Wijayanti	0845 549 280	umi93@example.net	Psr. Abang No. 994, Palu 16463, Kalbar	t	2026-08-24 10:58:30	2026-08-24 10:58:30
10	Anita Rahmawati S.Pt	0522 4043 6182	kacung.hartati@example.com	Psr. Abdul. Muis No. 312, Pematangsiantar 13072, Sumsel	t	2026-08-24 10:58:30	2026-08-24 10:58:30
11	Johan Mustofa	(+62) 21 3354 574	abudiman@example.net	Jr. M.T. Haryono No. 649, Administrasi Jakarta Pusat 48522, Jambi	t	2026-08-24 10:58:30	2026-08-24 10:58:30
12	Dadi Latupono	0249 8473 6008	ifa06@example.net	Ds. K.H. Maskur No. 294, Langsa 53171, Bali	t	2026-08-24 10:58:30	2026-08-24 10:58:30
13	Opung Sihombing S.T.	(+62) 319 6828 5188	ratna22@example.com	Ds. Sumpah Pemuda No. 687, Balikpapan 17963, NTT	t	2026-08-24 10:58:30	2026-08-24 10:58:30
14	Intan Kartika Novitasari M.Farm	0542 6132 550	sinaga.kasiyah@example.com	Ki. Imam Bonjol No. 663, Metro 50189, Banten	t	2026-08-24 10:58:30	2026-08-24 10:58:30
15	Perkasa Thamrin	(+62) 203 9012 9647	hana.waskita@example.net	Dk. Jakarta No. 485, Administrasi Jakarta Timur 97834, Riau	t	2026-08-24 10:58:30	2026-08-24 10:58:30
16	Uchita Nasyiah	(+62) 978 7123 904	luwes34@example.net	Jr. Umalas No. 785, Payakumbuh 42215, Aceh	t	2026-08-24 10:58:30	2026-08-24 10:58:30
17	Harjaya Asirwada Santoso	(+62) 24 5426 5275	citra30@example.net	Dk. Warga No. 543, Bekasi 37447, Malut	t	2026-08-24 10:58:30	2026-08-24 10:58:30
18	Carla Titi Riyanti S.H.	(+62) 745 8317 275	fitria72@example.org	Jln. Jakarta No. 829, Pematangsiantar 39174, Jabar	t	2026-08-24 10:58:30	2026-08-24 10:58:30
19	Belinda Zelda Puspasari S.Gz	(+62) 401 2623 609	hsamosir@example.net	Jln. Bak Air No. 952, Jambi 80833, Pabar	t	2026-08-24 10:58:30	2026-08-24 10:58:30
20	Icha Kuswandari	(+62) 541 1676 6984	ami.budiman@example.net	Psr. Tambun No. 342, Sukabumi 24079, Kalsel	t	2026-08-24 10:58:30	2026-08-24 10:58:30
21	Maya Yuliarti	0705 5949 921	dongoran.yunita@example.com	Gg. Karel S. Tubun No. 253, Banjar 16203, Kalbar	t	2026-08-24 10:58:30	2026-08-24 10:58:30
22	Rusman Suryono	(+62) 390 3054 0757	gsantoso@example.com	Psr. Sutoyo No. 776, Kendari 23030, Sumut	t	2026-08-24 10:58:39	2026-08-24 10:58:39
23	Cakrawala Wibisono	(+62) 28 9830 996	saptono.natalia@example.net	Jln. Asia Afrika No. 594, Banjarmasin 85097, Sumbar	t	2026-08-24 10:58:39	2026-08-24 10:58:39
24	Wakiman Wasita	0355 4651 5463	kambali87@example.net	Psr. Setiabudhi No. 162, Pontianak 92042, Sumut	t	2026-08-24 10:58:39	2026-08-24 10:58:39
25	Caket Kusumo	027 6941 0614	ifa.astuti@example.org	Ds. Krakatau No. 946, Metro 92555, Sumut	t	2026-08-24 10:58:39	2026-08-24 10:58:39
26	Gaman Pradipta	0933 4463 6104	bhidayat@example.com	Ds. Samanhudi No. 572, Tarakan 30723, Jatim	t	2026-08-24 10:58:39	2026-08-24 10:58:39
27	Purwanto Hakim	0687 3132 0856	kurniawan.rahman@example.net	Jln. Monginsidi No. 585, Banjarbaru 28949, Maluku	t	2026-08-24 10:58:39	2026-08-24 10:58:39
28	Wahyu Jailani	0286 8992 175	tyolanda@example.com	Gg. Tambun No. 750, Banjar 58272, Riau	t	2026-08-24 10:58:39	2026-08-24 10:58:39
29	Dodo Maheswara M.Ak	(+62) 883 777 813	halima.yuliarti@example.com	Gg. Jamika No. 599, Yogyakarta 88209, Lampung	t	2026-08-24 10:58:39	2026-08-24 10:58:39
30	Bambang Hutagalung	(+62) 678 7640 377	snatsir@example.com	Jln. Daan No. 508, Bima 91867, Papua	t	2026-08-24 10:58:39	2026-08-24 10:58:39
31	Karen Putri Wijayanti	(+62) 315 0517 912	waskita.tri@example.net	Psr. Sunaryo No. 382, Tebing Tinggi 19257, Papua	t	2026-08-24 10:58:39	2026-08-24 10:58:39
32	Nabila Susanti	(+62) 608 4500 142	ylaksmiwati@example.net	Ki. Ronggowarsito No. 217, Sungai Penuh 71604, DIY	t	2026-08-24 10:58:39	2026-08-24 10:58:39
33	Harja Heryanto Simbolon	(+62) 264 7872 3951	rika77@example.net	Kpg. Muwardi No. 793, Sungai Penuh 28785, Kaltara	t	2026-08-24 10:58:39	2026-08-24 10:58:39
34	Eva Halima Nasyiah	(+62) 815 9181 552	waluyo.lili@example.org	Jr. Jambu No. 581, Bengkulu 53535, Maluku	t	2026-08-24 10:58:39	2026-08-24 10:58:39
35	Artawan Siregar	(+62) 25 3397 036	cinthia81@example.com	Ki. Thamrin No. 41, Jayapura 87038, Kalbar	t	2026-08-24 10:58:39	2026-08-24 10:58:39
36	Sarah Jessica Namaga S.Kom	0409 4255 7054	putu35@example.net	Ds. Babadak No. 205, Medan 64935, Maluku	t	2026-08-24 10:58:39	2026-08-24 10:58:39
37	Karimah Oktaviani	(+62) 327 0157 791	hartati.olivia@example.com	Dk. Salatiga No. 336, Serang 75396, Jabar	t	2026-08-24 10:58:39	2026-08-24 10:58:39
38	Muni Mangunsong	0767 8289 9052	edi.nasyidah@example.net	Jr. Casablanca No. 335, Tangerang Selatan 96914, DKI	t	2026-08-24 10:58:39	2026-08-24 10:58:39
39	Heru Wadi Hakim	(+62) 459 1576 2904	slamet.wasita@example.net	Kpg. Gambang No. 539, Subulussalam 39090, Maluku	t	2026-08-24 10:58:39	2026-08-24 10:58:39
40	Hairyanto Pranawa Narpati	0940 5420 740	jasmin.wijayanti@example.org	Dk. Bakaru No. 490, Gunungsitoli 19197, Sulteng	t	2026-08-24 10:58:39	2026-08-24 10:58:39
41	Lidya Palastri	0650 0311 9532	ade61@example.org	Psr. Bak Air No. 10, Gunungsitoli 16875, Sumsel	t	2026-08-24 10:58:39	2026-08-24 10:58:39
42	Agnes Melani	(+62) 570 2589 989	nilam21@example.org	Jr. Yogyakarta No. 801, Surakarta 41778, Bali	t	2026-08-24 10:58:57	2026-08-24 10:58:57
43	Drajat Manullang	(+62) 723 1603 153	puspita.iriana@example.com	Dk. Balikpapan No. 81, Ternate 46563, Papua	t	2026-08-24 10:58:57	2026-08-24 10:58:57
44	Intan Pudjiastuti S.Sos	(+62) 974 5823 892	iswahyudi.lanjar@example.com	Ds. Bakti No. 638, Tidore Kepulauan 70792, Sumut	t	2026-08-24 10:58:57	2026-08-24 10:58:57
45	Kawaca Warsa Winarno	0238 3149 4527	eko80@example.com	Kpg. R.M. Said No. 570, Bekasi 66991, Aceh	t	2026-08-24 10:58:57	2026-08-24 10:58:57
46	Sabri Jaswadi Samosir	0892 2698 411	yriyanti@example.org	Ds. Basoka Raya No. 262, Cirebon 74356, Banten	t	2026-08-24 10:58:57	2026-08-24 10:58:57
47	Jindra Nababan	(+62) 612 1413 130	lala.sihombing@example.org	Ds. Surapati No. 986, Pasuruan 88250, Aceh	t	2026-08-24 10:58:57	2026-08-24 10:58:57
48	Kasusra Prasetyo	027 7990 8273	xpangestu@example.com	Ds. Ters. Jakarta No. 428, Manado 20668, Jatim	t	2026-08-24 10:58:57	2026-08-24 10:58:57
49	Ana Andriani	0884 4031 517	karimah.nasyidah@example.com	Psr. Baranangsiang No. 166, Bontang 93448, Pabar	t	2026-08-24 10:58:57	2026-08-24 10:58:57
50	Paiman Bagus Suwarno	(+62) 944 2576 8231	hardiansyah.hartaka@example.org	Psr. Sutarto No. 700, Solok 42885, Kaltim	t	2026-08-24 10:58:57	2026-08-24 10:58:57
51	Marsudi Wijaya	(+62) 588 2161 787	dalima.pudjiastuti@example.com	Ds. Abdul No. 211, Tarakan 92958, Papua	t	2026-08-24 10:58:57	2026-08-24 10:58:57
52	Anggabaya Jailani	(+62) 27 0307 2641	ulya.waskita@example.com	Kpg. Abdul No. 742, Prabumulih 68661, Malut	t	2026-08-24 10:58:57	2026-08-24 10:58:57
53	Wani Michelle Suryatmi	0433 7511 295	baktianto79@example.org	Ds. Villa No. 55, Bitung 22924, Jatim	t	2026-08-24 10:58:57	2026-08-24 10:58:57
54	Cakrawala Haryanto	0645 1460 3710	asmuni97@example.com	Ds. Hayam Wuruk No. 913, Samarinda 22960, Sumbar	t	2026-08-24 10:58:57	2026-08-24 10:58:57
55	Wardi Prakasa	(+62) 509 9434 6080	canggriawan@example.net	Psr. Ujung No. 316, Lubuklinggau 56763, Sulsel	t	2026-08-24 10:58:57	2026-08-24 10:58:57
56	Parman Firgantoro M.Farm	024 1552 6886	waskita.farhunnisa@example.org	Jr. Lembong No. 883, Banda Aceh 57955, Sultra	t	2026-08-24 10:58:57	2026-08-24 10:58:57
57	Ridwan Firgantoro	(+62) 346 8365 1506	riyanti.cindy@example.com	Jln. Bakhita No. 429, Kediri 95355, NTB	t	2026-08-24 10:58:57	2026-08-24 10:58:57
58	Naradi Mandala	0637 2712 114	radit.salahudin@example.net	Kpg. Jend. Sudirman No. 986, Bengkulu 10106, Sulsel	t	2026-08-24 10:58:57	2026-08-24 10:58:57
59	Galar Pradipta	(+62) 710 7500 288	zmulyani@example.com	Jr. Bayan No. 184, Pagar Alam 13507, DIY	t	2026-08-24 10:58:57	2026-08-24 10:58:57
60	Indra Pardi Sirait S.Pd	0373 2731 8410	faizah73@example.net	Gg. Bank Dagang Negara No. 337, Tasikmalaya 42752, Sulteng	t	2026-08-24 10:58:57	2026-08-24 10:58:57
61	Anastasia Pudjiastuti	029 0227 5188	ratih.sitorus@example.net	Jln. Perintis Kemerdekaan No. 947, Kupang 35434, Riau	t	2026-08-24 10:58:57	2026-08-24 10:58:57
62	Pelanggan Bengkel 1	08120000001	\N	Jl. Bengkel No.1	t	2026-08-24 14:00:50	2026-08-24 14:00:50
63	Pelanggan Bengkel 2	08120000002	\N	Jl. Bengkel No.2	t	2026-08-24 14:00:50	2026-08-24 14:00:50
64	Pelanggan Bengkel 3	08120000003	\N	Jl. Bengkel No.3	t	2026-08-24 14:00:50	2026-08-24 14:00:50
\.


--
-- Data for Name: expense_categories; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.expense_categories (id, name, description, is_active, created_at, updated_at) FROM stdin;
\.


--
-- Data for Name: failed_jobs; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.failed_jobs (id, uuid, connection, queue, payload, exception, failed_at) FROM stdin;
\.


--
-- Data for Name: inventory_logs; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.inventory_logs (id, product_id, user_id, type, qty_change, stock_before, stock_after, note, created_at, updated_at) FROM stdin;
5	1	1	sale	-2	37	35	POS: TRX/20260824/0001	2026-08-24 13:44:45	2026-08-24 13:44:45
6	31	1	initial	20	0	20	Stok awal dummy bengkel	2026-08-24 14:00:50	2026-08-24 14:00:50
7	32	1	initial	20	0	20	Stok awal dummy bengkel	2026-08-24 14:00:50	2026-08-24 14:00:50
8	33	1	initial	20	0	20	Stok awal dummy bengkel	2026-08-24 14:00:50	2026-08-24 14:00:50
9	34	1	initial	20	0	20	Stok awal dummy bengkel	2026-08-24 14:00:50	2026-08-24 14:00:50
10	35	1	initial	20	0	20	Stok awal dummy bengkel	2026-08-24 14:00:50	2026-08-24 14:00:50
11	31	1	sale	-1	20	19	POS: TRX/20260824/0002	2026-08-24 14:00:50	2026-08-24 14:00:50
12	31	1	sale	-2	19	17	POS: TRX/20260824/0003	2026-08-24 14:01:00	2026-08-24 14:01:00
13	32	1	sale	-1	20	19	POS: TRX/20260824/0004	2026-08-24 14:01:00	2026-08-24 14:01:00
14	33	1	sale	-1	20	19	POS: TRX/20260824/0005	2026-08-24 14:01:00	2026-08-24 14:01:00
16	9	4	sale	-2	47	45	POS: TRX/20260826/0001	2026-08-26 11:05:48	2026-08-26 11:05:48
\.


--
-- Data for Name: job_batches; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.job_batches (id, name, total_jobs, pending_jobs, failed_jobs, failed_job_ids, options, cancelled_at, created_at, finished_at) FROM stdin;
\.


--
-- Data for Name: jobs; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.jobs (id, queue, payload, attempts, reserved_at, available_at, created_at) FROM stdin;
\.


--
-- Data for Name: journal_entries; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.journal_entries (id, transaction_id, account_id, type, amount, entry_date, description, created_at, updated_at) FROM stdin;
\.


--
-- Data for Name: migrations; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.migrations (id, migration, batch) FROM stdin;
1	0001_01_01_000000_create_users_table	1
2	0001_01_01_000001_create_cache_table	1
3	0001_01_01_000002_create_jobs_table	1
4	2025_09_22_145432_add_two_factor_columns_to_users_table	1
5	2025_12_21_044209_create_categories_table	1
6	2025_12_21_044505_create_suppliers_table	1
7	2025_12_21_051038_create_units_table	1
8	2025_12_21_052916_create_products_table	1
9	2025_12_21_054000_create_customers_table	1
10	2025_12_21_054100_create_vehicles_table	1
11	2025_12_21_054200_create_technicians_table	1
12	2025_12_21_054300_create_service_orders_table	1
13	2025_12_21_054342_create_inventory_logs_table	1
14	2025_12_21_054400_create_service_order_items_table	1
15	2025_12_21_054500_create_service_order_services_table	1
16	2025_12_21_055735_create_unified_transactions_table	1
17	2025_12_21_064131_add_details_to_products_table	1
18	2025_12_21_071448_add_commission_features	1
19	2025_12_21_075830_add_commission_snapshot_to_items	1
20	2025_12_21_093540_update_transaction_types	1
21	2025_12_21_094308_create_accounting_tables	1
22	2025_12_21_113305_add_period_to_transactions	1
23	2025_12_21_123338_add_store_purchase_type	1
24	2025_12_21_130621_update_payment_methods_enum	1
25	2025_12_21_130903_update_payment_methods_enum	1
26	2025_12_21_152240_add_canteen_purchase_type	1
27	2025_12_21_152344_add_canteen_purchase_type	1
28	2025_12_22_031406_add_stock_opname_type	1
29	2025_12_22_073820_create_expense_categories_table	1
30	2025_12_22_085225_add_asset_type	1
31	2025_12_22_093127_edit_products_table	1
32	2025_12_22_093546_add_asset_depreciation_type	1
33	2025_12_22_153614_create_notifications_table	1
34	2025_12_23_033318_add_other_payment_method	1
35	2025_12_24_010430_create_stock_checks_table	1
36	2026_01_04_223706_create_stock_audit_locks_table	1
37	2026_01_05_005435_create_closing_periods_table	1
38	2026_01_05_011439_add_purchase_return_on_transactions_table	1
39	2026_01_08_080641_add_opening_balance_on_transactions_table	1
40	2026_08_24_201100_create_brands_table	2
41	2026_08_24_201200_create_warehouses_table	2
42	2026_08_24_201300_create_warehouse_stocks_table	2
43	2026_08_24_201400_add_brand_and_prd_fields_to_products_table	2
44	2026_08_24_201500_create_stock_receipts_tables	2
45	2026_08_24_201600_create_stock_ledgers_table	2
46	2026_08_24_201700_backfill_warehouses_and_stocks	2
47	2026_08_24_220000_add_performance_indexes	3
\.


--
-- Data for Name: notifications; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.notifications (id, type, notifiable_type, notifiable_id, data, read_at, created_at, updated_at) FROM stdin;
\.


--
-- Data for Name: password_reset_tokens; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.password_reset_tokens (email, token, created_at) FROM stdin;
\.


--
-- Data for Name: products; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.products (id, category_id, unit_id, supplier_id, name, sku, price_capital, price_selling, stock_current, stock_min_alert, ownership_type, is_active, created_at, updated_at, type, image_path, commission_fee, current_value, depreciation_rate, last_depreciation_date, brand_id, barcode, part_number, stock_max, description) FROM stdin;
15	8	3	1	Lampu Depan LED	9D7358	150000.00	250000.00	36	5	owned	t	2026-08-24 10:58:30	2026-08-26 10:05:24	GOODS	https://source.unsplash.com/300x300/?led+headlight+car	0.00	\N	0.00	\N	\N	\N	\N	\N	\N
1	10	1	1	Oli Mesin Shell 4L	C16FE0	280000.00	350000.00	35	5	owned	t	2026-08-24 10:58:30	2026-08-26 10:05:24	GOODS	https://source.unsplash.com/300x300/?engine+oil+shell+motor	0.00	\N	0.00	\N	\N	\N	\N	\N	\N
6	6	1	1	Aki GS 45Ah	31BEE8	650000.00	850000.00	14	5	owned	t	2026-08-24 10:58:30	2026-08-26 10:05:24	GOODS	https://source.unsplash.com/300x300/?car+battery+aki	0.00	\N	0.00	\N	\N	\N	\N	\N	\N
22	8	3	1	Gasket Set	BCDB14	90000.00	140000.00	34	5	owned	t	2026-08-24 10:58:30	2026-08-26 10:05:24	GOODS	https://source.unsplash.com/300x300/?engine+gasket+set	0.00	\N	0.00	\N	\N	\N	\N	\N	\N
27	5	5	1	Master Rem	EF0E82	250000.00	380000.00	52	5	owned	t	2026-08-24 10:58:30	2026-08-26 10:05:24	GOODS	https://source.unsplash.com/300x300/?brake+master+cylinder	0.00	\N	0.00	\N	\N	\N	\N	\N	\N
7	10	5	1	Ban Bridgestone 185/65	55311B	550000.00	750000.00	62	5	owned	t	2026-08-24 10:58:30	2026-08-26 10:05:24	GOODS	https://source.unsplash.com/300x300/?car+tire+bridgestone	0.00	\N	0.00	\N	\N	\N	\N	\N	\N
21	5	4	1	Piston Kit	B2C953	350000.00	500000.00	70	5	owned	t	2026-08-24 10:58:30	2026-08-26 10:05:24	GOODS	https://source.unsplash.com/300x300/?piston+engine+kit	0.00	\N	0.00	\N	\N	\N	\N	\N	\N
34	12	6	\N	Onderdil Dummy 4 - Filter Udara	SKU-DUMMY-004	90000.00	135000.00	20	5	owned	t	2026-08-24 14:00:50	2026-08-26 10:05:24	GOODS	https://source.unsplash.com/300x300/?air+filter+engine	0.00	\N	0.00	\N	7	899123450004	04465-0K244	100	Sparepart bengkel onderdil test printing
32	12	6	\N	Onderdil Dummy 2 - Kampas Rem Depan	SKU-DUMMY-002	70000.00	105000.00	19	5	owned	t	2026-08-24 14:00:50	2026-08-26 10:05:24	GOODS	https://source.unsplash.com/300x300/?brake+pad+disc	0.00	\N	0.00	\N	7	899123450002	04465-0K242	100	Sparepart bengkel onderdil test printing
5	7	5	1	Busi NGK	EF4485	25000.00	45000.00	23	5	owned	t	2026-08-24 10:58:30	2026-08-26 10:05:24	GOODS	https://source.unsplash.com/300x300/?ngk+spark+plug	0.00	\N	0.00	\N	\N	\N	\N	\N	\N
2	6	1	1	Filter Oli Toyota	6B3B8B	45000.00	75000.00	65	5	owned	t	2026-08-24 10:58:30	2026-08-26 10:05:24	GOODS	https://source.unsplash.com/300x300/?oil+filter+toyota	0.00	\N	0.00	\N	\N	\N	\N	\N	\N
8	1	3	1	Velg Racing 15"	8C6516	800000.00	1100000.00	50	5	owned	t	2026-08-24 10:58:30	2026-08-26 10:05:24	GOODS	https://source.unsplash.com/300x300/?racing+wheel+rim+alloy	0.00	\N	0.00	\N	\N	\N	\N	\N	\N
11	7	2	1	 bearing Roda	DC6511	75000.00	120000.00	11	5	owned	t	2026-08-24 10:58:30	2026-08-26 10:05:24	GOODS	https://source.unsplash.com/300x300/?wheel+bearing+car	0.00	\N	0.00	\N	\N	\N	\N	\N	\N
12	5	4	1	V-Belt	74F9B3	85000.00	130000.00	68	5	owned	t	2026-08-24 10:58:30	2026-08-26 10:05:24	GOODS	https://source.unsplash.com/300x300/?v+belt+motorcycle	0.00	\N	0.00	\N	\N	\N	\N	\N	\N
16	2	4	1	Spion Kiri	66EBB3	80000.00	130000.00	22	5	owned	t	2026-08-24 10:58:30	2026-08-26 10:05:24	GOODS	https://source.unsplash.com/300x300/?car+side+mirror	0.00	\N	0.00	\N	\N	\N	\N	\N	\N
13	9	4	1	Kanvas Kopling Set	D6D651	900000.00	1300000.00	47	5	owned	t	2026-08-24 10:58:30	2026-08-26 10:05:24	GOODS	https://source.unsplash.com/300x300/?clutch+disc+set	0.00	\N	0.00	\N	\N	\N	\N	\N	\N
18	3	4	1	Kaca Film	D93ACD	300000.00	500000.00	48	5	owned	t	2026-08-24 10:58:30	2026-08-26 10:05:24	GOODS	https://source.unsplash.com/300x300/?car+window+tint+film	0.00	\N	0.00	\N	\N	\N	\N	\N	\N
20	8	5	1	Bearing Kruk As	C50AA1	120000.00	180000.00	23	5	owned	t	2026-08-24 10:58:30	2026-08-26 10:05:24	GOODS	https://source.unsplash.com/300x300/?crankshaft+bearing	0.00	\N	0.00	\N	\N	\N	\N	\N	\N
24	4	3	1	Filter Udara	72B355	60000.00	95000.00	10	5	owned	t	2026-08-24 10:58:30	2026-08-26 10:05:24	GOODS	https://source.unsplash.com/300x300/?air+filter+motorcycle	0.00	\N	0.00	\N	\N	\N	\N	\N	\N
25	9	1	1	Filter Bensin	28BA04	50000.00	85000.00	13	5	owned	t	2026-08-24 10:58:30	2026-08-26 10:05:24	GOODS	https://source.unsplash.com/300x300/?fuel+filter+car	0.00	\N	0.00	\N	\N	\N	\N	\N	\N
26	5	5	1	Selang Rem	E9A66E	40000.00	75000.00	42	5	owned	t	2026-08-24 10:58:30	2026-08-26 10:05:24	GOODS	https://source.unsplash.com/300x300/?brake+hose+line	0.00	\N	0.00	\N	\N	\N	\N	\N	\N
28	8	2	1	Bohlam Sein	F85D81	15000.00	30000.00	41	5	owned	t	2026-08-24 10:58:30	2026-08-26 10:05:24	GOODS	https://source.unsplash.com/300x300/?turn+signal+bulb+car	0.00	\N	0.00	\N	\N	\N	\N	\N	\N
29	9	1	1	Klakson Hella	098531	120000.00	180000.00	59	5	owned	t	2026-08-24 10:58:30	2026-08-26 10:05:24	GOODS	https://source.unsplash.com/300x300/?car+horn+klakson	0.00	\N	0.00	\N	\N	\N	\N	\N	\N
17	1	3	1	Spion Kanan	93C758	80000.00	130000.00	50	5	owned	t	2026-08-24 10:58:30	2026-08-26 10:05:24	GOODS	https://source.unsplash.com/300x300/?side+mirror+right	0.00	\N	0.00	\N	\N	\N	\N	\N	\N
35	11	6	\N	Onderdil Dummy 5 - Rantai Keteng	SKU-DUMMY-005	100000.00	150000.00	20	5	owned	t	2026-08-24 14:00:50	2026-08-26 10:05:24	GOODS	https://source.unsplash.com/300x300/?timing+chain+cam	0.00	\N	0.00	\N	6	899123450005	04465-0K245	100	Sparepart bengkel onderdil test printing
19	7	4	1	Wiper Blade	95151A	40000.00	70000.00	58	5	owned	t	2026-08-24 10:58:30	2026-08-26 10:05:24	GOODS	https://source.unsplash.com/300x300/?wiper+blade+car	0.00	\N	0.00	\N	\N	\N	\N	\N	\N
3	9	4	1	Kampas Rem Depan	906A01	180000.00	250000.00	23	5	owned	t	2026-08-24 10:58:30	2026-08-26 10:05:24	GOODS	https://source.unsplash.com/300x300/?brake+pad+front+disc	0.00	\N	0.00	\N	\N	\N	\N	\N	\N
23	5	2	1	Seal Oli	0D1B4B	15000.00	30000.00	36	5	owned	t	2026-08-24 10:58:30	2026-08-26 10:05:24	GOODS	https://source.unsplash.com/300x300/?oil+seal+engine	0.00	\N	0.00	\N	\N	\N	\N	\N	\N
4	6	5	1	Kampas Rem Belakang	7F59A5	160000.00	230000.00	66	5	owned	t	2026-08-24 10:58:30	2026-08-26 10:10:55	GOODS	products/mvOdkhheJBI2cQoXsX8RaF0WOdPjsGdpa24exm8r.jpg	0.00	\N	0.00	\N	\N	\N	\N	\N	\N
9	1	4	1	Shockbreaker Depan	11EBEB	450000.00	650000.00	45	5	owned	t	2026-08-24 10:58:30	2026-08-26 11:05:48	GOODS	https://source.unsplash.com/300x300/?shock+absorber+front	0.00	\N	0.00	\N	\N	\N	\N	\N	\N
14	6	1	1	Radiator Coolant 4L	2F65F6	80000.00	120000.00	29	5	owned	t	2026-08-24 10:58:30	2026-08-26 10:05:24	GOODS	https://source.unsplash.com/300x300/?radiator+coolant+car	0.00	\N	0.00	\N	\N	\N	\N	\N	\N
10	10	4	1	Shockbreaker Belakang	6EF576	400000.00	600000.00	39	5	owned	t	2026-08-24 10:58:30	2026-08-26 10:05:24	GOODS	https://source.unsplash.com/300x300/?rear+shock+absorber	0.00	\N	0.00	\N	\N	\N	\N	\N	\N
30	1	3	1	CDI Racing	5BDAEF	250000.00	400000.00	50	5	owned	t	2026-08-24 10:58:30	2026-08-26 10:05:24	GOODS	https://source.unsplash.com/300x300/?cdi+racing+ignition	0.00	\N	0.00	\N	\N	\N	\N	\N	\N
31	11	6	\N	Onderdil Dummy 1 - Oli Shell 4L	SKU-DUMMY-001	60000.00	90000.00	17	5	owned	t	2026-08-24 14:00:50	2026-08-26 10:05:24	GOODS	https://source.unsplash.com/300x300/?motor+oil+4l	0.00	\N	0.00	\N	6	899123450001	04465-0K241	100	Sparepart bengkel onderdil test printing
33	11	6	\N	Onderdil Dummy 3 - Busi NGK	SKU-DUMMY-003	80000.00	120000.00	19	5	owned	t	2026-08-24 14:00:50	2026-08-26 10:05:24	GOODS	https://source.unsplash.com/300x300/?spark+plug+ngk+iridium	0.00	\N	0.00	\N	6	899123450003	04465-0K243	100	Sparepart bengkel onderdil test printing
\.


--
-- Data for Name: service_order_items; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.service_order_items (id, service_order_id, product_id, item_name, quantity, price, subtotal, created_at, updated_at) FROM stdin;
1	2	24	Filter Udara	2	95000.00	190000.00	2026-08-24 10:58:40	2026-08-24 10:58:40
2	3	2	Filter Oli Toyota	2	75000.00	150000.00	2026-08-24 10:58:40	2026-08-24 10:58:40
3	3	10	Shockbreaker Belakang	3	600000.00	1800000.00	2026-08-24 10:58:40	2026-08-24 10:58:40
4	3	17	Spion Kanan	1	130000.00	130000.00	2026-08-24 10:58:40	2026-08-24 10:58:40
5	3	29	Klakson Hella	3	180000.00	540000.00	2026-08-24 10:58:40	2026-08-24 10:58:40
6	4	7	Ban Bridgestone 185/65	1	750000.00	750000.00	2026-08-24 10:58:57	2026-08-24 10:58:57
7	4	17	Spion Kanan	2	130000.00	260000.00	2026-08-24 10:58:57	2026-08-24 10:58:57
8	5	4	Kampas Rem Belakang	2	230000.00	460000.00	2026-08-24 10:58:57	2026-08-24 10:58:57
9	5	19	Wiper Blade	3	70000.00	210000.00	2026-08-24 10:58:57	2026-08-24 10:58:57
10	6	12	V-Belt	3	130000.00	390000.00	2026-08-24 10:58:57	2026-08-24 10:58:57
11	6	14	Radiator Coolant 4L	1	120000.00	120000.00	2026-08-24 10:58:57	2026-08-24 10:58:57
12	6	17	Spion Kanan	3	130000.00	390000.00	2026-08-24 10:58:57	2026-08-24 10:58:57
13	6	19	Wiper Blade	3	70000.00	210000.00	2026-08-24 10:58:57	2026-08-24 10:58:57
14	7	2	Filter Oli Toyota	3	75000.00	225000.00	2026-08-24 10:58:57	2026-08-24 10:58:57
15	7	3	Kampas Rem Depan	2	250000.00	500000.00	2026-08-24 10:58:57	2026-08-24 10:58:57
16	7	6	Aki GS 45Ah	3	850000.00	2550000.00	2026-08-24 10:58:57	2026-08-24 10:58:57
17	7	10	Shockbreaker Belakang	2	600000.00	1200000.00	2026-08-24 10:58:57	2026-08-24 10:58:57
18	8	29	Klakson Hella	2	180000.00	360000.00	2026-08-24 10:58:57	2026-08-24 10:58:57
19	9	4	Kampas Rem Belakang	2	230000.00	460000.00	2026-08-24 10:58:57	2026-08-24 10:58:57
20	9	7	Ban Bridgestone 185/65	1	750000.00	750000.00	2026-08-24 10:58:57	2026-08-24 10:58:57
21	9	17	Spion Kanan	2	130000.00	260000.00	2026-08-24 10:58:57	2026-08-24 10:58:57
22	9	19	Wiper Blade	3	70000.00	210000.00	2026-08-24 10:58:57	2026-08-24 10:58:57
23	10	5	Busi NGK	1	45000.00	45000.00	2026-08-24 10:58:57	2026-08-24 10:58:57
24	10	9	Shockbreaker Depan	3	650000.00	1950000.00	2026-08-24 10:58:57	2026-08-24 10:58:57
25	10	23	Seal Oli	1	30000.00	30000.00	2026-08-24 10:58:57	2026-08-24 10:58:57
26	10	27	Master Rem	1	380000.00	380000.00	2026-08-24 10:58:57	2026-08-24 10:58:57
27	11	7	Ban Bridgestone 185/65	2	750000.00	1500000.00	2026-08-24 10:58:57	2026-08-24 10:58:57
28	11	19	Wiper Blade	1	70000.00	70000.00	2026-08-24 10:58:57	2026-08-24 10:58:57
29	11	29	Klakson Hella	1	180000.00	180000.00	2026-08-24 10:58:57	2026-08-24 10:58:57
30	12	6	Aki GS 45Ah	1	850000.00	850000.00	2026-08-24 10:58:57	2026-08-24 10:58:57
31	12	10	Shockbreaker Belakang	2	600000.00	1200000.00	2026-08-24 10:58:57	2026-08-24 10:58:57
32	13	1	Oli Mesin Shell 4L	3	350000.00	1050000.00	2026-08-24 10:58:57	2026-08-24 10:58:57
33	13	10	Shockbreaker Belakang	2	600000.00	1200000.00	2026-08-24 10:58:57	2026-08-24 10:58:57
34	13	14	Radiator Coolant 4L	2	120000.00	240000.00	2026-08-24 10:58:57	2026-08-24 10:58:57
35	13	19	Wiper Blade	2	70000.00	140000.00	2026-08-24 10:58:57	2026-08-24 10:58:57
36	14	4	Kampas Rem Belakang	1	230000.00	230000.00	2026-08-24 10:58:57	2026-08-24 10:58:57
37	14	26	Selang Rem	1	75000.00	75000.00	2026-08-24 10:58:58	2026-08-24 10:58:58
38	15	23	Seal Oli	2	30000.00	60000.00	2026-08-24 10:58:58	2026-08-24 10:58:58
39	16	7	Ban Bridgestone 185/65	2	750000.00	1500000.00	2026-08-24 10:58:58	2026-08-24 10:58:58
40	17	4	Kampas Rem Belakang	3	230000.00	690000.00	2026-08-24 10:58:58	2026-08-24 10:58:58
41	17	9	Shockbreaker Depan	1	650000.00	650000.00	2026-08-24 10:58:58	2026-08-24 10:58:58
42	17	15	Lampu Depan LED	2	250000.00	500000.00	2026-08-24 10:58:58	2026-08-24 10:58:58
43	17	22	Gasket Set	1	140000.00	140000.00	2026-08-24 10:58:58	2026-08-24 10:58:58
44	18	8	Velg Racing 15"	1	1100000.00	1100000.00	2026-08-24 10:58:58	2026-08-24 10:58:58
45	18	18	Kaca Film	2	500000.00	1000000.00	2026-08-24 10:58:58	2026-08-24 10:58:58
46	19	6	Aki GS 45Ah	2	850000.00	1700000.00	2026-08-24 10:58:58	2026-08-24 10:58:58
47	19	22	Gasket Set	2	140000.00	280000.00	2026-08-24 10:58:58	2026-08-24 10:58:58
48	19	27	Master Rem	3	380000.00	1140000.00	2026-08-24 10:58:58	2026-08-24 10:58:58
49	20	7	Ban Bridgestone 185/65	3	750000.00	2250000.00	2026-08-24 10:58:58	2026-08-24 10:58:58
50	20	21	Piston Kit	1	500000.00	500000.00	2026-08-24 10:58:58	2026-08-24 10:58:58
51	21	17	Spion Kanan	2	130000.00	260000.00	2026-08-24 10:58:58	2026-08-24 10:58:58
52	21	23	Seal Oli	2	30000.00	60000.00	2026-08-24 10:58:58	2026-08-24 10:58:58
53	22	6	Aki GS 45Ah	1	850000.00	850000.00	2026-08-24 10:58:58	2026-08-24 10:58:58
54	22	15	Lampu Depan LED	2	250000.00	500000.00	2026-08-24 10:58:58	2026-08-24 10:58:58
55	22	26	Selang Rem	2	75000.00	150000.00	2026-08-24 10:58:58	2026-08-24 10:58:58
56	22	28	Bohlam Sein	2	30000.00	60000.00	2026-08-24 10:58:58	2026-08-24 10:58:58
57	23	3	Kampas Rem Depan	2	250000.00	500000.00	2026-08-24 10:58:58	2026-08-24 10:58:58
58	23	19	Wiper Blade	3	70000.00	210000.00	2026-08-24 10:58:58	2026-08-24 10:58:58
59	24	8	Velg Racing 15"	2	1100000.00	2200000.00	2026-08-24 10:58:58	2026-08-24 10:58:58
60	24	30	CDI Racing	3	400000.00	1200000.00	2026-08-24 10:58:58	2026-08-24 10:58:58
61	25	28	Bohlam Sein	2	30000.00	60000.00	2026-08-24 10:58:58	2026-08-24 10:58:58
62	26	16	Spion Kiri	1	130000.00	130000.00	2026-08-24 10:58:58	2026-08-24 10:58:58
63	26	17	Spion Kanan	1	130000.00	130000.00	2026-08-24 10:58:58	2026-08-24 10:58:58
64	26	18	Kaca Film	3	500000.00	1500000.00	2026-08-24 10:58:58	2026-08-24 10:58:58
65	26	19	Wiper Blade	1	70000.00	70000.00	2026-08-24 10:58:58	2026-08-24 10:58:58
66	27	3	Kampas Rem Depan	2	250000.00	500000.00	2026-08-24 10:58:58	2026-08-24 10:58:58
67	27	11	 bearing Roda	1	120000.00	120000.00	2026-08-24 10:58:58	2026-08-24 10:58:58
68	27	16	Spion Kiri	3	130000.00	390000.00	2026-08-24 10:58:58	2026-08-24 10:58:58
69	27	27	Master Rem	2	380000.00	760000.00	2026-08-24 10:58:58	2026-08-24 10:58:58
70	28	2	Filter Oli Toyota	1	75000.00	75000.00	2026-08-24 10:58:58	2026-08-24 10:58:58
71	28	21	Piston Kit	3	500000.00	1500000.00	2026-08-24 10:58:58	2026-08-24 10:58:58
\.


--
-- Data for Name: service_order_services; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.service_order_services (id, service_order_id, technician_id, service_name, cost, commission_amount, created_at, updated_at) FROM stdin;
1	2	3	Spooring	100000.00	10000.00	2026-08-24 10:58:40	2026-08-24 10:58:40
2	3	12	Balancing	100000.00	10000.00	2026-08-24 10:58:40	2026-08-24 10:58:40
3	4	13	Ganti Oli	50000.00	5000.00	2026-08-24 10:58:57	2026-08-24 10:58:57
4	5	11	Ganti Kampas	150000.00	15000.00	2026-08-24 10:58:57	2026-08-24 10:58:57
5	6	23	Ganti Kampas	100000.00	10000.00	2026-08-24 10:58:57	2026-08-24 10:58:57
6	7	25	Ganti Kampas	150000.00	22500.00	2026-08-24 10:58:57	2026-08-24 10:58:57
7	8	25	Cuci Mobil	250000.00	37500.00	2026-08-24 10:58:57	2026-08-24 10:58:57
8	8	25	Tune Up	250000.00	37500.00	2026-08-24 10:58:57	2026-08-24 10:58:57
9	9	15	Tune Up	100000.00	15000.00	2026-08-24 10:58:57	2026-08-24 10:58:57
10	9	15	Cuci Mobil	250000.00	37500.00	2026-08-24 10:58:57	2026-08-24 10:58:57
11	10	10	Overhaul Mesin	100000.00	10000.00	2026-08-24 10:58:57	2026-08-24 10:58:57
12	11	20	Servis Rem	250000.00	12500.00	2026-08-24 10:58:57	2026-08-24 10:58:57
13	11	20	Servis AC	150000.00	7500.00	2026-08-24 10:58:57	2026-08-24 10:58:57
14	12	20	Overhaul Mesin	250000.00	12500.00	2026-08-24 10:58:57	2026-08-24 10:58:57
15	12	20	Servis Rem	50000.00	2500.00	2026-08-24 10:58:57	2026-08-24 10:58:57
16	13	20	Cuci Mobil	100000.00	5000.00	2026-08-24 10:58:57	2026-08-24 10:58:57
17	13	20	Spooring	75000.00	3750.00	2026-08-24 10:58:57	2026-08-24 10:58:57
18	14	2	Servis AC	100000.00	5000.00	2026-08-24 10:58:58	2026-08-24 10:58:58
19	15	18	Ganti Kampas	250000.00	12500.00	2026-08-24 10:58:58	2026-08-24 10:58:58
20	16	23	Servis AC	75000.00	7500.00	2026-08-24 10:58:58	2026-08-24 10:58:58
21	16	23	Tune Up	75000.00	7500.00	2026-08-24 10:58:58	2026-08-24 10:58:58
22	17	15	Ganti Oli	100000.00	15000.00	2026-08-24 10:58:58	2026-08-24 10:58:58
23	18	9	Balancing	100000.00	5000.00	2026-08-24 10:58:58	2026-08-24 10:58:58
24	18	9	Servis AC	75000.00	3750.00	2026-08-24 10:58:58	2026-08-24 10:58:58
25	19	3	Ganti Kampas	100000.00	10000.00	2026-08-24 10:58:58	2026-08-24 10:58:58
26	19	3	Balancing	250000.00	25000.00	2026-08-24 10:58:58	2026-08-24 10:58:58
27	20	6	Spooring	50000.00	5000.00	2026-08-24 10:58:58	2026-08-24 10:58:58
28	21	9	Servis AC	150000.00	7500.00	2026-08-24 10:58:58	2026-08-24 10:58:58
29	21	9	Tune Up	100000.00	5000.00	2026-08-24 10:58:58	2026-08-24 10:58:58
30	22	13	Servis AC	75000.00	7500.00	2026-08-24 10:58:58	2026-08-24 10:58:58
31	23	2	Spooring	100000.00	5000.00	2026-08-24 10:58:58	2026-08-24 10:58:58
32	23	2	Overhaul Mesin	100000.00	5000.00	2026-08-24 10:58:58	2026-08-24 10:58:58
33	24	12	Balancing	150000.00	15000.00	2026-08-24 10:58:58	2026-08-24 10:58:58
34	25	10	Ganti Oli	50000.00	5000.00	2026-08-24 10:58:58	2026-08-24 10:58:58
35	25	10	Servis Rem	250000.00	25000.00	2026-08-24 10:58:58	2026-08-24 10:58:58
36	26	25	Ganti Oli	250000.00	37500.00	2026-08-24 10:58:58	2026-08-24 10:58:58
37	26	25	Ganti Kampas	75000.00	11250.00	2026-08-24 10:58:58	2026-08-24 10:58:58
38	27	5	Ganti Kampas	100000.00	15000.00	2026-08-24 10:58:58	2026-08-24 10:58:58
39	28	6	Overhaul Mesin	50000.00	5000.00	2026-08-24 10:58:58	2026-08-24 10:58:58
40	28	6	Ganti Oli	75000.00	7500.00	2026-08-24 10:58:58	2026-08-24 10:58:58
\.


--
-- Data for Name: service_orders; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.service_orders (id, invoice_code, customer_id, vehicle_id, user_id, technician_id, complaint, diagnosis, estimated_cost, parts_cost, service_cost, discount, final_amount, status, payment_method, payment_status, started_at, completed_at, delivered_at, notes, created_at, updated_at) FROM stdin;
7	SO/20260824/0006	56	84	1	25	Ganti oli + tune up	Kabel putus	0.00	4475000.00	150000.00	0.00	4625000.00	COMPLETED	DEBT	UNPAID	2026-08-10 15:39:04	2026-07-30 22:16:37	\N	\N	2026-07-30 22:31:50	2026-08-24 10:58:57
2	SO/20260824/0001	37	55	1	3	Ganti oli + tune up	Kampas kopling aus	0.00	190000.00	100000.00	0.00	290000.00	IN_PROGRESS	TRANSFER	UNPAID	2026-08-15 00:19:25	\N	\N	Quo sint voluptatem voluptatem id nam.	2026-08-09 01:35:39	2026-08-24 10:58:40
18	SO/20260824/0017	58	86	1	9	Ganti ban	\N	0.00	2100000.00	175000.00	0.00	2275000.00	PENDING	CASH	UNPAID	\N	\N	\N	Non nihil laborum harum.	2026-08-02 00:40:49	2026-08-24 10:58:58
11	SO/20260824/0010	54	80	1	20	Kelistrikan error	Radiator bocor	0.00	1750000.00	400000.00	10000.00	2140000.00	PENDING	QRIS	UNPAID	\N	\N	\N	\N	2026-07-30 11:41:40	2026-08-24 10:58:57
8	SO/20260824/0007	60	88	1	25	Rem berbunyi	Kampas kopling aus	0.00	360000.00	500000.00	0.00	860000.00	WAITING_PARTS	CASH	PAID	2026-08-13 11:10:22	\N	\N	Sint facere repellat reprehenderit libero quia.	2026-07-27 22:25:20	2026-08-24 10:58:57
3	SO/20260824/0002	34	50	1	12	Kopling selip	Radiator bocor	0.00	2620000.00	100000.00	0.00	2720000.00	COMPLETED	DEBT	UNPAID	2026-08-07 20:15:36	2026-08-07 19:59:41	\N	\N	2026-08-20 09:29:50	2026-08-24 10:58:40
15	SO/20260824/0014	47	68	1	18	Ganti oli + tune up	Busi kotor	0.00	60000.00	250000.00	25000.00	285000.00	COMPLETED	CASH	UNPAID	2026-07-25 14:35:15	2026-08-19 01:42:36	\N	Doloribus ipsum odio id totam voluptatem vel a.	2026-08-16 07:48:56	2026-08-24 10:58:58
4	SO/20260824/0003	60	88	1	13	Ganti ban	\N	0.00	1010000.00	50000.00	0.00	1060000.00	COMPLETED	QRIS	PAID	2026-08-20 11:51:42	2026-08-20 20:06:37	\N	\N	2026-08-18 06:46:40	2026-08-24 10:58:57
12	SO/20260824/0011	57	85	1	20	Ganti ban	Kabel putus	0.00	2050000.00	300000.00	0.00	2350000.00	WAITING_PARTS	DEBT	UNPAID	2026-08-21 09:03:12	\N	\N	Commodi eveniet aut et labore aspernatur.	2026-08-10 08:15:57	2026-08-24 10:58:57
5	SO/20260824/0004	45	65	1	11	Ganti ban	Perlu spooring	0.00	670000.00	150000.00	0.00	820000.00	DELIVERED	CASH	PAID	2026-08-12 21:27:04	2026-08-16 15:47:40	2026-08-01 07:56:32	Omnis vero quam aut occaecati perspiciatis ut.	2026-08-07 09:55:25	2026-08-24 10:58:57
9	SO/20260824/0008	59	87	1	15	Kelistrikan error	Radiator bocor	0.00	1680000.00	350000.00	25000.00	2005000.00	WAITING_PARTS	DEBT	PAID	2026-08-05 22:53:54	\N	\N	Sit quod placeat voluptatem enim.	2026-08-18 22:01:35	2026-08-24 10:58:57
16	SO/20260824/0015	59	87	1	23	Rem berbunyi	Busi kotor	0.00	1500000.00	150000.00	0.00	1650000.00	DELIVERED	TRANSFER	PAID	2026-08-10 19:54:48	2026-08-12 16:29:57	2026-08-14 20:23:08	\N	2026-08-03 05:37:17	2026-08-24 10:58:58
6	SO/20260824/0005	56	84	1	23	Ganti oli + tune up	Perlu spooring	0.00	1110000.00	100000.00	25000.00	1185000.00	WAITING_PARTS	QRIS	UNPAID	2026-08-13 23:37:21	\N	\N	Amet nisi ut fugit qui.	2026-08-13 15:21:00	2026-08-24 10:58:57
21	SO/20260824/0020	49	70	1	9	Rem berbunyi	Kampas kopling aus	0.00	320000.00	250000.00	10000.00	560000.00	IN_PROGRESS	TRANSFER	UNPAID	2026-08-16 01:37:29	\N	\N	\N	2026-08-10 15:16:12	2026-08-24 10:58:58
10	SO/20260824/0009	57	85	1	10	AC tidak dingin	Ban aus	0.00	2405000.00	100000.00	0.00	2505000.00	PENDING	QRIS	UNPAID	\N	\N	\N	Et esse ipsam voluptatibus fugit laudantium.	2026-07-31 04:09:03	2026-08-24 10:58:57
13	SO/20260824/0012	57	85	1	20	Ganti ban	Freon habis	0.00	2630000.00	175000.00	0.00	2805000.00	IN_PROGRESS	TRANSFER	UNPAID	2026-08-17 07:03:09	\N	\N	Voluptas expedita et fuga dignissimos sed.	2026-08-12 15:25:34	2026-08-24 10:58:57
19	SO/20260824/0018	54	79	1	3	AC tidak dingin	Perlu spooring	0.00	3120000.00	350000.00	0.00	3470000.00	COMPLETED	TRANSFER	UNPAID	2026-08-12 02:29:29	2026-07-30 18:45:48	\N	Voluptatem ex sed exercitationem autem dignissimos assumenda laborum.	2026-08-17 00:51:05	2026-08-24 10:58:58
25	SO/20260824/0024	50	72	1	10	Kopling selip	Busi kotor	0.00	60000.00	300000.00	0.00	360000.00	WAITING_PARTS	CASH	UNPAID	2026-07-24 12:55:24	\N	\N	\N	2026-08-23 04:08:41	2026-08-24 10:58:58
17	SO/20260824/0016	46	67	1	15	Mesin brebet	\N	0.00	1980000.00	100000.00	0.00	2080000.00	COMPLETED	DEBT	UNPAID	2026-08-06 14:29:42	2026-08-09 22:59:36	\N	\N	2026-08-24 05:50:17	2026-08-24 10:58:58
14	SO/20260824/0013	45	65	1	2	Servis rutin 10rb KM	Kabel putus	0.00	305000.00	100000.00	0.00	405000.00	WAITING_PARTS	TRANSFER	PAID	2026-07-30 04:47:45	\N	\N	\N	2026-07-25 17:17:46	2026-08-24 10:58:58
23	SO/20260824/0022	48	69	1	2	Ganti ban	Kabel putus	0.00	710000.00	200000.00	10000.00	900000.00	IN_PROGRESS	DEBT	PAID	2026-08-19 21:15:47	\N	\N	\N	2026-08-02 17:36:40	2026-08-24 10:58:58
20	SO/20260824/0019	58	86	1	6	Mesin brebet	Perlu spooring	0.00	2750000.00	50000.00	10000.00	2790000.00	COMPLETED	CASH	UNPAID	2026-08-23 18:36:19	2026-08-11 14:38:58	\N	\N	2026-08-12 21:47:22	2026-08-24 10:58:58
26	SO/20260824/0025	52	76	1	25	Overheat	Kampas kopling aus	0.00	1830000.00	325000.00	25000.00	2130000.00	WAITING_PARTS	TRANSFER	PAID	2026-08-05 04:30:47	\N	\N	Expedita facilis aperiam necessitatibus libero.	2026-07-25 23:04:51	2026-08-24 10:58:58
22	SO/20260824/0021	56	84	1	13	Mesin brebet	Perlu ganti oli dan filter	0.00	1560000.00	75000.00	0.00	1635000.00	WAITING_PARTS	QRIS	UNPAID	2026-07-25 01:35:31	\N	\N	Occaecati inventore voluptas facere eos quis quia aliquam.	2026-07-27 14:42:08	2026-08-24 10:58:58
24	SO/20260824/0023	58	86	1	12	Rem berbunyi	Kabel putus	0.00	3400000.00	150000.00	25000.00	3525000.00	PENDING	QRIS	PAID	\N	\N	\N	\N	2026-08-09 19:17:16	2026-08-24 10:58:58
27	SO/20260824/0026	54	80	1	5	Ganti oli + tune up	Radiator bocor	0.00	1770000.00	100000.00	25000.00	1845000.00	IN_PROGRESS	DEBT	UNPAID	2026-08-07 01:44:33	\N	\N	Ut accusantium pariatur aut necessitatibus placeat est sit praesentium.	2026-08-18 02:16:07	2026-08-24 10:58:58
28	SO/20260824/0027	47	68	1	6	Ganti oli + tune up	Kampas rem tipis	0.00	1575000.00	125000.00	0.00	1700000.00	WAITING_PARTS	QRIS	PAID	2026-07-31 11:29:49	\N	\N	\N	2026-08-15 18:01:22	2026-08-24 10:58:58
\.


--
-- Data for Name: sessions; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.sessions (id, user_id, ip_address, user_agent, payload, last_activity) FROM stdin;
\.


--
-- Data for Name: stock_audit_locks; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.stock_audit_locks (id, period_name, is_locked, locked_by, locked_at, created_at, updated_at) FROM stdin;
\.


--
-- Data for Name: stock_checks; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.stock_checks (id, product_id, user_id, check_date, period_name, system_qty, physical_qty, variance, notes, created_at, updated_at) FROM stdin;
\.


--
-- Data for Name: stock_ledgers; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.stock_ledgers (id, product_id, warehouse_id, user_id, type, reference_type, reference_id, qty_in, qty_out, balance, notes, created_at, updated_at) FROM stdin;
1	1	1	\N	OPENING	\N	\N	37	0	37	Backfill dari stock_current existing	2026-08-24 13:12:38	2026-08-24 13:12:38
2	5	1	\N	OPENING	\N	\N	23	0	23	Backfill dari stock_current existing	2026-08-24 13:12:38	2026-08-24 13:12:38
3	8	1	\N	OPENING	\N	\N	50	0	50	Backfill dari stock_current existing	2026-08-24 13:12:38	2026-08-24 13:12:38
4	11	1	\N	OPENING	\N	\N	11	0	11	Backfill dari stock_current existing	2026-08-24 13:12:38	2026-08-24 13:12:38
5	12	1	\N	OPENING	\N	\N	68	0	68	Backfill dari stock_current existing	2026-08-24 13:12:38	2026-08-24 13:12:38
6	13	1	\N	OPENING	\N	\N	47	0	47	Backfill dari stock_current existing	2026-08-24 13:12:38	2026-08-24 13:12:38
7	14	1	\N	OPENING	\N	\N	29	0	29	Backfill dari stock_current existing	2026-08-24 13:12:38	2026-08-24 13:12:38
8	16	1	\N	OPENING	\N	\N	22	0	22	Backfill dari stock_current existing	2026-08-24 13:12:38	2026-08-24 13:12:38
9	18	1	\N	OPENING	\N	\N	48	0	48	Backfill dari stock_current existing	2026-08-24 13:12:38	2026-08-24 13:12:38
10	20	1	\N	OPENING	\N	\N	23	0	23	Backfill dari stock_current existing	2026-08-24 13:12:38	2026-08-24 13:12:38
11	24	1	\N	OPENING	\N	\N	10	0	10	Backfill dari stock_current existing	2026-08-24 13:12:38	2026-08-24 13:12:38
12	25	1	\N	OPENING	\N	\N	13	0	13	Backfill dari stock_current existing	2026-08-24 13:12:38	2026-08-24 13:12:38
13	26	1	\N	OPENING	\N	\N	42	0	42	Backfill dari stock_current existing	2026-08-24 13:12:38	2026-08-24 13:12:38
14	28	1	\N	OPENING	\N	\N	41	0	41	Backfill dari stock_current existing	2026-08-24 13:12:38	2026-08-24 13:12:38
15	29	1	\N	OPENING	\N	\N	59	0	59	Backfill dari stock_current existing	2026-08-24 13:12:38	2026-08-24 13:12:38
16	30	1	\N	OPENING	\N	\N	50	0	50	Backfill dari stock_current existing	2026-08-24 13:12:38	2026-08-24 13:12:38
17	17	1	\N	OPENING	\N	\N	50	0	50	Backfill dari stock_current existing	2026-08-24 13:12:38	2026-08-24 13:12:38
18	19	1	\N	OPENING	\N	\N	58	0	58	Backfill dari stock_current existing	2026-08-24 13:12:38	2026-08-24 13:12:38
19	2	1	\N	OPENING	\N	\N	65	0	65	Backfill dari stock_current existing	2026-08-24 13:12:38	2026-08-24 13:12:38
20	3	1	\N	OPENING	\N	\N	23	0	23	Backfill dari stock_current existing	2026-08-24 13:12:38	2026-08-24 13:12:38
21	10	1	\N	OPENING	\N	\N	39	0	39	Backfill dari stock_current existing	2026-08-24 13:12:38	2026-08-24 13:12:38
22	23	1	\N	OPENING	\N	\N	36	0	36	Backfill dari stock_current existing	2026-08-24 13:12:38	2026-08-24 13:12:38
23	4	1	\N	OPENING	\N	\N	66	0	66	Backfill dari stock_current existing	2026-08-24 13:12:38	2026-08-24 13:12:38
24	9	1	\N	OPENING	\N	\N	47	0	47	Backfill dari stock_current existing	2026-08-24 13:12:38	2026-08-24 13:12:38
25	15	1	\N	OPENING	\N	\N	36	0	36	Backfill dari stock_current existing	2026-08-24 13:12:38	2026-08-24 13:12:38
26	6	1	\N	OPENING	\N	\N	14	0	14	Backfill dari stock_current existing	2026-08-24 13:12:38	2026-08-24 13:12:38
27	22	1	\N	OPENING	\N	\N	34	0	34	Backfill dari stock_current existing	2026-08-24 13:12:38	2026-08-24 13:12:38
28	27	1	\N	OPENING	\N	\N	52	0	52	Backfill dari stock_current existing	2026-08-24 13:12:38	2026-08-24 13:12:38
29	7	1	\N	OPENING	\N	\N	62	0	62	Backfill dari stock_current existing	2026-08-24 13:12:38	2026-08-24 13:12:38
30	21	1	\N	OPENING	\N	\N	70	0	70	Backfill dari stock_current existing	2026-08-24 13:12:38	2026-08-24 13:12:38
35	31	1	1	OPENING	\N	\N	20	0	20	Stok awal dummy bengkel	2026-08-24 14:00:50	2026-08-24 14:00:50
36	32	1	1	OPENING	\N	\N	20	0	20	Stok awal dummy bengkel	2026-08-24 14:00:50	2026-08-24 14:00:50
37	33	1	1	OPENING	\N	\N	20	0	20	Stok awal dummy bengkel	2026-08-24 14:00:50	2026-08-24 14:00:50
38	34	1	1	OPENING	\N	\N	20	0	20	Stok awal dummy bengkel	2026-08-24 14:00:50	2026-08-24 14:00:50
39	35	1	1	OPENING	\N	\N	20	0	20	Stok awal dummy bengkel	2026-08-24 14:00:50	2026-08-24 14:00:50
40	31	1	1	SALE	App\\Models\\Transaction	2	0	1	19	POS: TRX/20260824/0002	2026-08-24 14:00:50	2026-08-24 14:00:50
41	31	1	1	SALE	App\\Models\\Transaction	3	0	2	17	POS: TRX/20260824/0003	2026-08-24 14:01:00	2026-08-24 14:01:00
42	32	1	1	SALE	App\\Models\\Transaction	4	0	1	19	POS: TRX/20260824/0004	2026-08-24 14:01:00	2026-08-24 14:01:00
43	33	1	1	SALE	App\\Models\\Transaction	5	0	1	19	POS: TRX/20260824/0005	2026-08-24 14:01:00	2026-08-24 14:01:00
\.


--
-- Data for Name: stock_receipt_items; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.stock_receipt_items (id, stock_receipt_id, product_id, qty, price_buy, subtotal, notes, created_at, updated_at) FROM stdin;
\.


--
-- Data for Name: stock_receipts; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.stock_receipts (id, document_number, warehouse_id, receipt_date, supplier_name, supplier_id, notes, status, created_by, created_at, updated_at) FROM stdin;
\.


--
-- Data for Name: suppliers; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.suppliers (id, name, contact_person, phone, address, is_active, created_at, updated_at) FROM stdin;
1	Supplier Default	Supplier	08123456789	Alamat Supplier	t	2026-08-24 09:55:31	2026-08-24 09:55:31
\.


--
-- Data for Name: technicians; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.technicians (id, name, phone, specialization, commission_rate, is_active, created_at, updated_at) FROM stdin;
1	Teknisi Umum	08111111111	Umum	10.00	t	2026-08-24 09:55:31	2026-08-24 09:55:31
2	Rachel Usamah	(+62) 585 0489 738	Transmisi	5.00	t	2026-08-24 10:58:30	2026-08-24 10:58:30
3	Kala Natsir	(+62) 276 7674 945	Umum	10.00	t	2026-08-24 10:58:30	2026-08-24 10:58:30
4	Sarah Oktaviani	0654 9543 536	Mesin	5.00	t	2026-08-24 10:58:30	2026-08-24 10:58:30
5	Edi Saputra S.Pt	(+62) 837 8414 221	Mesin	15.00	t	2026-08-24 10:58:30	2026-08-24 10:58:30
6	Ulya Qori Nuraini S.Pd	0646 4949 425	Kaki-kaki	10.00	t	2026-08-24 10:58:30	2026-08-24 10:58:30
7	Setya Jaga Sirait M.TI.	0684 0546 127	Kaki-kaki	5.00	t	2026-08-24 10:58:30	2026-08-24 10:58:30
8	Dewi Purwanti	0546 9309 1689	Kaki-kaki	15.00	t	2026-08-24 10:58:30	2026-08-24 10:58:30
9	Ami Andriani	0469 7188 872	Mesin	5.00	t	2026-08-24 10:58:30	2026-08-24 10:58:30
10	Dalima Laksmiwati	0650 6222 176	Body	10.00	t	2026-08-24 10:58:39	2026-08-24 10:58:39
11	Kusuma Embuh Saragih S.Kom	0616 0011 8530	Umum	10.00	t	2026-08-24 10:58:39	2026-08-24 10:58:39
12	Kariman Waskita	0646 4755 266	Kaki-kaki	10.00	t	2026-08-24 10:58:39	2026-08-24 10:58:39
13	Prasetyo Okta Tampubolon	0207 0423 7274	Transmisi	10.00	t	2026-08-24 10:58:39	2026-08-24 10:58:39
14	Rusman Bala Situmorang S.Pd	0512 7339 554	Kaki-kaki	5.00	t	2026-08-24 10:58:39	2026-08-24 10:58:39
15	Dodo Yusuf Hutapea M.TI.	0844 3806 5668	Kelistrikan	15.00	t	2026-08-24 10:58:39	2026-08-24 10:58:39
16	Respati Hidayat	0460 4802 397	Transmisi	10.00	t	2026-08-24 10:58:39	2026-08-24 10:58:39
17	Kasiran Hutagalung	0235 8986 8360	Transmisi	5.00	t	2026-08-24 10:58:39	2026-08-24 10:58:39
18	Ratih Mayasari	(+62) 616 9400 8465	Umum	5.00	t	2026-08-24 10:58:57	2026-08-24 10:58:57
19	Puspa Febi Nurdiyanti	0861 886 204	Kelistrikan	5.00	t	2026-08-24 10:58:57	2026-08-24 10:58:57
20	Ayu Mulyani	(+62) 849 746 581	Transmisi	5.00	t	2026-08-24 10:58:57	2026-08-24 10:58:57
21	Galak Siregar S.E.I	0873 5241 5213	Transmisi	15.00	t	2026-08-24 10:58:57	2026-08-24 10:58:57
22	Dodo Upik Maheswara S.H.	(+62) 637 0694 1575	Transmisi	10.00	t	2026-08-24 10:58:57	2026-08-24 10:58:57
23	Victoria Nova Halimah	0289 1905 275	Mesin	10.00	t	2026-08-24 10:58:57	2026-08-24 10:58:57
24	Karya Irawan	0240 3570 3190	Umum	10.00	t	2026-08-24 10:58:57	2026-08-24 10:58:57
25	Winda Purnawati	0536 3652 883	Kelistrikan	15.00	t	2026-08-24 10:58:57	2026-08-24 10:58:57
\.


--
-- Data for Name: transaction_items; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.transaction_items (id, transaction_id, product_id, item_name, quantity, price, subtotal, created_at, updated_at, executor_id, commission_amount) FROM stdin;
1	1	1	Oli Mesin Shell 4L	2	350000.00	700000.00	2026-08-24 13:44:45	2026-08-24 13:44:45	\N	0.00
2	2	31	Onderdil Dummy 1 - Oli Shell 4L	1	90000.00	90000.00	2026-08-24 14:00:50	2026-08-24 14:00:50	\N	0.00
3	3	31	Onderdil Dummy 1 - Oli Shell 4L	2	90000.00	180000.00	2026-08-24 14:01:00	2026-08-24 14:01:00	\N	0.00
4	4	32	Onderdil Dummy 2 - Kampas Rem Depan	1	105000.00	105000.00	2026-08-24 14:01:00	2026-08-24 14:01:00	\N	0.00
5	5	33	Onderdil Dummy 3 - Busi NGK	1	120000.00	120000.00	2026-08-24 14:01:00	2026-08-24 14:01:00	\N	0.00
6	6	9	Shockbreaker Depan	2	650000.00	1300000.00	2026-08-26 11:05:48	2026-08-26 11:05:48	\N	0.00
\.


--
-- Data for Name: transactions; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.transactions (id, invoice_code, customer_id, user_id, type, payment_method, status, total_amount, discount, final_amount, notes, created_at, updated_at, period) FROM stdin;
1	TRX/20260824/0001	\N	1	STORE_SALE	CASH	PAID	700000.00	0.00	700000.00	[Target: 101.01]	2026-08-24 13:44:44	2026-08-24 13:44:44	\N
2	TRX/20260824/0002	62	1	STORE_SALE	CASH	PAID	90000.00	0.00	90000.00	Penjualan onderdil bengkel - Onderdil Dummy 1 - Oli Shell 4L [Target: 101.01]	2026-08-24 14:00:50	2026-08-24 14:00:50	\N
3	TRX/20260824/0003	62	1	STORE_SALE	CASH	PAID	180000.00	0.00	180000.00	Penjualan onderdil bengkel - Onderdil Dummy 1 - Oli Shell 4L [Target: 101.01]	2026-08-24 14:01:00	2026-08-24 14:01:00	\N
4	TRX/20260824/0004	63	1	STORE_SALE	TRANSFER	PAID	105000.00	0.00	105000.00	Penjualan onderdil bengkel - Onderdil Dummy 2 - Kampas Rem Depan [Target: 101.02]	2026-08-24 14:01:00	2026-08-24 14:01:00	\N
5	TRX/20260824/0005	64	1	STORE_SALE	QRIS	PAID	120000.00	0.00	120000.00	Penjualan onderdil bengkel - Onderdil Dummy 3 - Busi NGK [Target: 101.02]	2026-08-24 14:01:00	2026-08-24 14:01:00	\N
6	TRX/20260826/0001	\N	4	STORE_SALE	CASH	PAID	1300000.00	0.00	1300000.00	[Target: 101.01]	2026-08-26 11:05:48	2026-08-26 11:05:48	\N
\.


--
-- Data for Name: units; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.units (id, name, abbreviation, created_at, updated_at) FROM stdin;
1	Pcs	Pcs	2026-08-24 09:55:31	2026-08-24 09:55:31
2	Set	Set	2026-08-24 09:55:31	2026-08-24 09:55:31
3	Liter	L	2026-08-24 09:55:31	2026-08-24 09:55:31
4	Botol	Btl	2026-08-24 09:55:31	2026-08-24 09:55:31
5	Box	Box	2026-08-24 09:55:31	2026-08-24 09:55:31
6	Pieces	PCS	2026-08-24 14:00:50	2026-08-24 14:00:50
\.


--
-- Data for Name: users; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.users (id, name, email, email_verified_at, password, role, is_active, remember_token, created_at, updated_at, two_factor_secret, two_factor_recovery_codes, two_factor_confirmed_at) FROM stdin;
1	Admin Bengkel	admin@bengkel.com	2026-08-24 09:55:31	$2y$04$f9FADNrV1A9GWq8uz/Vxc.WIsHE7dasgi0QKRjTYDdDeagyZX0hqW	admin	t	\N	2026-08-24 09:55:31	2026-08-24 09:55:31	\N	\N	\N
2	Kasir Bengkel	kasir@bengkel.com	2026-08-24 09:55:31	$2y$04$nXpKFgn5/MmUgsDFAFUSwOvYl6a3SUIbwsSLV16Sl52mw03tGAbLW	cashier	t	\N	2026-08-24 09:55:31	2026-08-24 09:55:31	\N	\N	\N
3	Staff Bengkel	staff@bengkel.com	2026-08-24 09:55:31	$2y$04$Xc7MYorcLxyvJAriF6FLQexgXynI0Aawxk7oLXrN8dUXQ9JyO6pDi	staff	t	\N	2026-08-24 09:55:31	2026-08-24 09:55:31	\N	\N	\N
4	Bengkel Admin	bengkel@admin.com	\N	$2y$04$ymrlDi/2iJg3Vx.cYCb8Ne4.aIQE.Dl4v84Big/..7RoTfgwF1w/i	admin	t	\N	2026-08-25 03:13:44	2026-08-25 03:13:44	\N	\N	\N
\.


--
-- Data for Name: vehicles; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.vehicles (id, customer_id, brand, type, year, plate_number, color, engine_number, chassis_number, notes, created_at, updated_at) FROM stdin;
1	1	Toyota	Avanza	2020	B 1234 ABC	Putih	\N	\N	\N	2026-08-24 09:55:45	2026-08-24 09:55:45
2	2	Nissan	Livina	2015	LC 8216 ERE	Putih	\N	\N	\N	2026-08-24 10:58:30	2026-08-24 10:58:30
3	3	Daihatsu	Xenia	2024	NC 7502 OFN	Abu-abu	\N	\N	\N	2026-08-24 10:58:30	2026-08-24 10:58:30
4	3	Honda	Jazz	2021	BY 9699 DVS	Biru	\N	\N	\N	2026-08-24 10:58:30	2026-08-24 10:58:30
5	4	Toyota	Innova	2023	EE 8649 OBT	Putih	\N	\N	\N	2026-08-24 10:58:30	2026-08-24 10:58:30
6	4	Honda	Vario	2019	PS 4773 PMJ	Hitam	\N	\N	\N	2026-08-24 10:58:30	2026-08-24 10:58:30
7	5	Honda	Brio	2023	XA 2463 UJS	Abu-abu	\N	\N	\N	2026-08-24 10:58:30	2026-08-24 10:58:30
8	6	Daihatsu	Xenia	2021	UZ 5239 YQI	Abu-abu	\N	\N	\N	2026-08-24 10:58:30	2026-08-24 10:58:30
9	6	Suzuki	Ertiga	2019	VK 5173 GGQ	Hitam	\N	\N	\N	2026-08-24 10:58:30	2026-08-24 10:58:30
10	7	Toyota	Avanza	2020	SN 8502 YXL	Putih	\N	\N	\N	2026-08-24 10:58:30	2026-08-24 10:58:30
11	7	Daihatsu	Xenia	2020	WU 4597 XXN	Merah	\N	\N	\N	2026-08-24 10:58:30	2026-08-24 10:58:30
12	8	Nissan	Livina	2023	TH 2694 MCS	Biru	\N	\N	\N	2026-08-24 10:58:30	2026-08-24 10:58:30
13	8	Honda	Jazz	2023	CJ 1000 TQH	Putih	\N	\N	\N	2026-08-24 10:58:30	2026-08-24 10:58:30
14	9	Honda	Jazz	2020	MY 7338 SEN	Putih	\N	\N	\N	2026-08-24 10:58:30	2026-08-24 10:58:30
15	9	Mitsubishi	Xpander	2020	BS 9561 JOX	Silver	\N	\N	\N	2026-08-24 10:58:30	2026-08-24 10:58:30
16	10	Daihatsu	Xenia	2017	QY 6518 ZVW	Abu-abu	\N	\N	\N	2026-08-24 10:58:30	2026-08-24 10:58:30
17	10	Nissan	Livina	2018	KK 2582 LRR	Biru	\N	\N	\N	2026-08-24 10:58:30	2026-08-24 10:58:30
18	11	Yamaha	NMAX	2017	CA 9142 KRJ	Merah	\N	\N	\N	2026-08-24 10:58:30	2026-08-24 10:58:30
19	12	Yamaha	NMAX	2022	SM 4912 GLL	Putih	\N	\N	\N	2026-08-24 10:58:30	2026-08-24 10:58:30
20	12	Suzuki	Ertiga	2018	NP 7644 UKF	Putih	\N	\N	\N	2026-08-24 10:58:30	2026-08-24 10:58:30
21	13	Honda	Jazz	2017	FF 8446 WUE	Silver	\N	\N	\N	2026-08-24 10:58:30	2026-08-24 10:58:30
22	14	Mitsubishi	Xpander	2018	HQ 5569 ITQ	Abu-abu	\N	\N	\N	2026-08-24 10:58:30	2026-08-24 10:58:30
23	14	Daihatsu	Xenia	2023	WT 2010 VOU	Biru	\N	\N	\N	2026-08-24 10:58:30	2026-08-24 10:58:30
24	15	Suzuki	Ertiga	2018	CF 7765 KQP	Merah	\N	\N	\N	2026-08-24 10:58:30	2026-08-24 10:58:30
25	16	Mitsubishi	Xpander	2024	PW 2452 BBL	Abu-abu	\N	\N	\N	2026-08-24 10:58:30	2026-08-24 10:58:30
26	17	Nissan	Livina	2021	RY 7274 VTB	Abu-abu	\N	\N	\N	2026-08-24 10:58:30	2026-08-24 10:58:30
27	17	Honda	Brio	2022	EN 4515 PMR	Silver	\N	\N	\N	2026-08-24 10:58:30	2026-08-24 10:58:30
28	18	Honda	Vario	2023	HM 2132 ZBI	Abu-abu	\N	\N	\N	2026-08-24 10:58:30	2026-08-24 10:58:30
29	18	Suzuki	Ertiga	2022	QO 9030 EUY	Putih	\N	\N	\N	2026-08-24 10:58:30	2026-08-24 10:58:30
30	19	Mitsubishi	Xpander	2022	KH 3550 OSJ	Putih	\N	\N	\N	2026-08-24 10:58:30	2026-08-24 10:58:30
31	20	Toyota	Avanza	2017	IY 6328 TGN	Abu-abu	\N	\N	\N	2026-08-24 10:58:30	2026-08-24 10:58:30
32	21	Suzuki	Ertiga	2021	KQ 4782 PRJ	Biru	\N	\N	\N	2026-08-24 10:58:30	2026-08-24 10:58:30
33	21	Honda	Brio	2016	YB 4821 OHM	Biru	\N	\N	\N	2026-08-24 10:58:30	2026-08-24 10:58:30
34	22	Nissan	Livina	2015	CR 4237 CLM	Abu-abu	\N	\N	\N	2026-08-24 10:58:39	2026-08-24 10:58:39
35	22	Nissan	Livina	2016	YW 9389 LTT	Putih	\N	\N	\N	2026-08-24 10:58:39	2026-08-24 10:58:39
36	23	Daihatsu	Xenia	2018	LR 4183 IBE	Biru	\N	\N	\N	2026-08-24 10:58:39	2026-08-24 10:58:39
37	24	Toyota	Avanza	2021	AC 1548 FRS	Merah	\N	\N	\N	2026-08-24 10:58:39	2026-08-24 10:58:39
38	25	Suzuki	Ertiga	2015	QT 5804 MHC	Putih	\N	\N	\N	2026-08-24 10:58:39	2026-08-24 10:58:39
39	25	Mitsubishi	Xpander	2018	NW 2200 AZE	Hitam	\N	\N	\N	2026-08-24 10:58:39	2026-08-24 10:58:39
40	26	Honda	Brio	2021	NI 5619 MYI	Merah	\N	\N	\N	2026-08-24 10:58:39	2026-08-24 10:58:39
41	27	Suzuki	Ertiga	2019	LK 2276 ZNE	Merah	\N	\N	\N	2026-08-24 10:58:39	2026-08-24 10:58:39
42	28	Honda	Brio	2019	JX 7902 DZI	Merah	\N	\N	\N	2026-08-24 10:58:39	2026-08-24 10:58:39
43	29	Honda	Vario	2018	PX 4911 FOP	Biru	\N	\N	\N	2026-08-24 10:58:39	2026-08-24 10:58:39
44	30	Yamaha	NMAX	2016	TL 9142 PZR	Hitam	\N	\N	\N	2026-08-24 10:58:39	2026-08-24 10:58:39
45	30	Yamaha	NMAX	2016	TN 7896 MXE	Merah	\N	\N	\N	2026-08-24 10:58:39	2026-08-24 10:58:39
46	31	Daihatsu	Xenia	2024	OI 8148 RZC	Merah	\N	\N	\N	2026-08-24 10:58:39	2026-08-24 10:58:39
47	32	Honda	Vario	2019	EK 1400 YJK	Merah	\N	\N	\N	2026-08-24 10:58:39	2026-08-24 10:58:39
48	32	Toyota	Innova	2020	DC 4340 HYX	Abu-abu	\N	\N	\N	2026-08-24 10:58:39	2026-08-24 10:58:39
49	33	Suzuki	Ertiga	2021	LL 6705 XCN	Putih	\N	\N	\N	2026-08-24 10:58:39	2026-08-24 10:58:39
50	34	Daihatsu	Xenia	2016	MU 2143 OTD	Biru	\N	\N	\N	2026-08-24 10:58:39	2026-08-24 10:58:39
51	35	Honda	Jazz	2022	HM 9048 DTF	Silver	\N	\N	\N	2026-08-24 10:58:39	2026-08-24 10:58:39
52	35	Mitsubishi	Xpander	2024	QN 1099 CNY	Merah	\N	\N	\N	2026-08-24 10:58:39	2026-08-24 10:58:39
53	36	Nissan	Livina	2023	YN 3187 WBP	Biru	\N	\N	\N	2026-08-24 10:58:39	2026-08-24 10:58:39
54	36	Honda	Vario	2018	OG 6593 CMA	Merah	\N	\N	\N	2026-08-24 10:58:39	2026-08-24 10:58:39
55	37	Nissan	Livina	2017	LZ 1891 DZR	Hitam	\N	\N	\N	2026-08-24 10:58:39	2026-08-24 10:58:39
56	38	Nissan	Livina	2017	QQ 9684 PDP	Silver	\N	\N	\N	2026-08-24 10:58:39	2026-08-24 10:58:39
57	38	Honda	Jazz	2022	BP 6596 ALM	Putih	\N	\N	\N	2026-08-24 10:58:39	2026-08-24 10:58:39
58	39	Mitsubishi	Xpander	2018	YJ 8424 NAP	Putih	\N	\N	\N	2026-08-24 10:58:39	2026-08-24 10:58:39
59	39	Yamaha	NMAX	2020	RH 1568 BXZ	Silver	\N	\N	\N	2026-08-24 10:58:39	2026-08-24 10:58:39
60	40	Daihatsu	Xenia	2024	HW 8799 WCJ	Abu-abu	\N	\N	\N	2026-08-24 10:58:39	2026-08-24 10:58:39
61	41	Toyota	Avanza	2020	AQ 5953 SND	Abu-abu	\N	\N	\N	2026-08-24 10:58:39	2026-08-24 10:58:39
62	42	Honda	Jazz	2018	RU 3686 DAM	Abu-abu	\N	\N	\N	2026-08-24 10:58:57	2026-08-24 10:58:57
63	43	Nissan	Livina	2015	PR 8596 CET	Putih	\N	\N	\N	2026-08-24 10:58:57	2026-08-24 10:58:57
64	44	Honda	Vario	2024	AB 9589 WFD	Abu-abu	\N	\N	\N	2026-08-24 10:58:57	2026-08-24 10:58:57
65	45	Suzuki	Ertiga	2020	LO 7255 AJP	Biru	\N	\N	\N	2026-08-24 10:58:57	2026-08-24 10:58:57
66	45	Daihatsu	Xenia	2024	YX 3317 AEB	Merah	\N	\N	\N	2026-08-24 10:58:57	2026-08-24 10:58:57
67	46	Yamaha	NMAX	2016	YL 3592 AUR	Hitam	\N	\N	\N	2026-08-24 10:58:57	2026-08-24 10:58:57
68	47	Yamaha	NMAX	2024	IQ 3562 IJO	Abu-abu	\N	\N	\N	2026-08-24 10:58:57	2026-08-24 10:58:57
69	48	Toyota	Avanza	2015	IZ 4920 MIS	Abu-abu	\N	\N	\N	2026-08-24 10:58:57	2026-08-24 10:58:57
70	49	Nissan	Livina	2020	UB 3257 THX	Merah	\N	\N	\N	2026-08-24 10:58:57	2026-08-24 10:58:57
71	50	Daihatsu	Xenia	2019	JG 1632 CYW	Abu-abu	\N	\N	\N	2026-08-24 10:58:57	2026-08-24 10:58:57
72	50	Daihatsu	Xenia	2020	RJ 1983 BXR	Abu-abu	\N	\N	\N	2026-08-24 10:58:57	2026-08-24 10:58:57
73	51	Mitsubishi	Xpander	2021	RO 7835 HHZ	Biru	\N	\N	\N	2026-08-24 10:58:57	2026-08-24 10:58:57
74	51	Honda	Brio	2019	YA 6184 DKE	Merah	\N	\N	\N	2026-08-24 10:58:57	2026-08-24 10:58:57
75	52	Honda	Jazz	2016	EL 8765 XJE	Putih	\N	\N	\N	2026-08-24 10:58:57	2026-08-24 10:58:57
76	52	Suzuki	Ertiga	2017	CE 4178 WBO	Merah	\N	\N	\N	2026-08-24 10:58:57	2026-08-24 10:58:57
77	53	Honda	Brio	2017	JU 7461 HER	Hitam	\N	\N	\N	2026-08-24 10:58:57	2026-08-24 10:58:57
78	53	Toyota	Innova	2022	AI 1956 FEY	Hitam	\N	\N	\N	2026-08-24 10:58:57	2026-08-24 10:58:57
79	54	Honda	Jazz	2024	HU 2554 XVO	Hitam	\N	\N	\N	2026-08-24 10:58:57	2026-08-24 10:58:57
80	54	Suzuki	Ertiga	2017	QX 4192 UDL	Abu-abu	\N	\N	\N	2026-08-24 10:58:57	2026-08-24 10:58:57
81	55	Honda	Vario	2023	CJ 1078 TUG	Merah	\N	\N	\N	2026-08-24 10:58:57	2026-08-24 10:58:57
82	55	Daihatsu	Xenia	2015	JN 1595 PZW	Merah	\N	\N	\N	2026-08-24 10:58:57	2026-08-24 10:58:57
83	56	Toyota	Avanza	2015	GB 6300 WBB	Merah	\N	\N	\N	2026-08-24 10:58:57	2026-08-24 10:58:57
84	56	Yamaha	NMAX	2021	MS 6553 SRK	Hitam	\N	\N	\N	2026-08-24 10:58:57	2026-08-24 10:58:57
85	57	Yamaha	NMAX	2018	JK 7863 APE	Abu-abu	\N	\N	\N	2026-08-24 10:58:57	2026-08-24 10:58:57
86	58	Daihatsu	Xenia	2023	JI 8440 WCS	Silver	\N	\N	\N	2026-08-24 10:58:57	2026-08-24 10:58:57
87	59	Nissan	Livina	2022	YD 9950 XOJ	Abu-abu	\N	\N	\N	2026-08-24 10:58:57	2026-08-24 10:58:57
88	60	Nissan	Livina	2016	JM 8195 RBI	Silver	\N	\N	\N	2026-08-24 10:58:57	2026-08-24 10:58:57
89	60	Honda	Jazz	2022	ZC 1521 BII	Biru	\N	\N	\N	2026-08-24 10:58:57	2026-08-24 10:58:57
90	61	Nissan	Livina	2023	CR 9001 WCK	Putih	\N	\N	\N	2026-08-24 10:58:57	2026-08-24 10:58:57
\.


--
-- Data for Name: warehouse_stocks; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.warehouse_stocks (id, warehouse_id, product_id, qty, reserved_qty, created_at, updated_at) FROM stdin;
1	1	1	37	0	2026-08-24 13:12:38	2026-08-24 13:12:38
2	1	5	23	0	2026-08-24 13:12:38	2026-08-24 13:12:38
3	1	8	50	0	2026-08-24 13:12:38	2026-08-24 13:12:38
4	1	11	11	0	2026-08-24 13:12:38	2026-08-24 13:12:38
5	1	12	68	0	2026-08-24 13:12:38	2026-08-24 13:12:38
6	1	13	47	0	2026-08-24 13:12:38	2026-08-24 13:12:38
7	1	14	29	0	2026-08-24 13:12:38	2026-08-24 13:12:38
8	1	16	22	0	2026-08-24 13:12:38	2026-08-24 13:12:38
9	1	18	48	0	2026-08-24 13:12:38	2026-08-24 13:12:38
10	1	20	23	0	2026-08-24 13:12:38	2026-08-24 13:12:38
11	1	24	10	0	2026-08-24 13:12:38	2026-08-24 13:12:38
12	1	25	13	0	2026-08-24 13:12:38	2026-08-24 13:12:38
13	1	26	42	0	2026-08-24 13:12:38	2026-08-24 13:12:38
14	1	28	41	0	2026-08-24 13:12:38	2026-08-24 13:12:38
15	1	29	59	0	2026-08-24 13:12:38	2026-08-24 13:12:38
16	1	30	50	0	2026-08-24 13:12:38	2026-08-24 13:12:38
17	1	17	50	0	2026-08-24 13:12:38	2026-08-24 13:12:38
18	1	19	58	0	2026-08-24 13:12:38	2026-08-24 13:12:38
19	1	2	65	0	2026-08-24 13:12:38	2026-08-24 13:12:38
20	1	3	23	0	2026-08-24 13:12:38	2026-08-24 13:12:38
21	1	10	39	0	2026-08-24 13:12:38	2026-08-24 13:12:38
22	1	23	36	0	2026-08-24 13:12:38	2026-08-24 13:12:38
23	1	4	66	0	2026-08-24 13:12:38	2026-08-24 13:12:38
24	1	9	47	0	2026-08-24 13:12:38	2026-08-24 13:12:38
25	1	15	36	0	2026-08-24 13:12:38	2026-08-24 13:12:38
26	1	6	14	0	2026-08-24 13:12:38	2026-08-24 13:12:38
27	1	22	34	0	2026-08-24 13:12:38	2026-08-24 13:12:38
28	1	27	52	0	2026-08-24 13:12:38	2026-08-24 13:12:38
29	1	7	62	0	2026-08-24 13:12:38	2026-08-24 13:12:38
30	1	21	70	0	2026-08-24 13:12:38	2026-08-24 13:12:38
34	1	34	20	0	2026-08-24 14:00:50	2026-08-24 14:00:50
35	1	35	20	0	2026-08-24 14:00:50	2026-08-24 14:00:50
31	1	31	17	0	2026-08-24 14:00:50	2026-08-24 14:01:00
32	1	32	19	0	2026-08-24 14:00:50	2026-08-24 14:01:00
33	1	33	19	0	2026-08-24 14:00:50	2026-08-24 14:01:00
\.


--
-- Data for Name: warehouses; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.warehouses (id, code, name, slug, address, phone, pic_name, is_active, is_default, created_at, updated_at) FROM stdin;
1	GDG-001	Gudang Utama	gudang-utama	Alamat Gudang Utama	\N	\N	t	t	2026-08-24 13:12:38	2026-08-24 13:12:38
\.


--
-- Name: accounts_id_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.accounts_id_seq', 1, false);


--
-- Name: brands_id_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.brands_id_seq', 7, true);


--
-- Name: categories_id_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.categories_id_seq', 12, true);


--
-- Name: closing_periods_id_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.closing_periods_id_seq', 1, false);


--
-- Name: customers_id_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.customers_id_seq', 64, true);


--
-- Name: expense_categories_id_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.expense_categories_id_seq', 1, false);


--
-- Name: failed_jobs_id_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.failed_jobs_id_seq', 1, false);


--
-- Name: inventory_logs_id_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.inventory_logs_id_seq', 16, true);


--
-- Name: jobs_id_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.jobs_id_seq', 1, false);


--
-- Name: journal_entries_id_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.journal_entries_id_seq', 1, false);


--
-- Name: migrations_id_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.migrations_id_seq', 47, true);


--
-- Name: products_id_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.products_id_seq', 35, true);


--
-- Name: service_order_items_id_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.service_order_items_id_seq', 71, true);


--
-- Name: service_order_services_id_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.service_order_services_id_seq', 40, true);


--
-- Name: service_orders_id_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.service_orders_id_seq', 28, true);


--
-- Name: stock_audit_locks_id_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.stock_audit_locks_id_seq', 1, false);


--
-- Name: stock_checks_id_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.stock_checks_id_seq', 1, false);


--
-- Name: stock_ledgers_id_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.stock_ledgers_id_seq', 44, true);


--
-- Name: stock_receipt_items_id_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.stock_receipt_items_id_seq', 1, false);


--
-- Name: stock_receipts_id_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.stock_receipts_id_seq', 1, false);


--
-- Name: suppliers_id_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.suppliers_id_seq', 1, true);


--
-- Name: technicians_id_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.technicians_id_seq', 25, true);


--
-- Name: transaction_items_id_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.transaction_items_id_seq', 6, true);


--
-- Name: transactions_id_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.transactions_id_seq', 6, true);


--
-- Name: units_id_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.units_id_seq', 6, true);


--
-- Name: users_id_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.users_id_seq', 4, true);


--
-- Name: vehicles_id_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.vehicles_id_seq', 90, true);


--
-- Name: warehouse_stocks_id_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.warehouse_stocks_id_seq', 35, true);


--
-- Name: warehouses_id_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.warehouses_id_seq', 1, true);


--
-- Name: accounts accounts_code_unique; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.accounts
    ADD CONSTRAINT accounts_code_unique UNIQUE (code);


--
-- Name: accounts accounts_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.accounts
    ADD CONSTRAINT accounts_pkey PRIMARY KEY (id);


--
-- Name: brands brands_code_unique; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.brands
    ADD CONSTRAINT brands_code_unique UNIQUE (code);


--
-- Name: brands brands_name_unique; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.brands
    ADD CONSTRAINT brands_name_unique UNIQUE (name);


--
-- Name: brands brands_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.brands
    ADD CONSTRAINT brands_pkey PRIMARY KEY (id);


--
-- Name: cache_locks cache_locks_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.cache_locks
    ADD CONSTRAINT cache_locks_pkey PRIMARY KEY (key);


--
-- Name: cache cache_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.cache
    ADD CONSTRAINT cache_pkey PRIMARY KEY (key);


--
-- Name: categories categories_name_unique; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.categories
    ADD CONSTRAINT categories_name_unique UNIQUE (name);


--
-- Name: categories categories_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.categories
    ADD CONSTRAINT categories_pkey PRIMARY KEY (id);


--
-- Name: closing_periods closing_periods_month_year_unique; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.closing_periods
    ADD CONSTRAINT closing_periods_month_year_unique UNIQUE (month, year);


--
-- Name: closing_periods closing_periods_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.closing_periods
    ADD CONSTRAINT closing_periods_pkey PRIMARY KEY (id);


--
-- Name: customers customers_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.customers
    ADD CONSTRAINT customers_pkey PRIMARY KEY (id);


--
-- Name: expense_categories expense_categories_name_unique; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.expense_categories
    ADD CONSTRAINT expense_categories_name_unique UNIQUE (name);


--
-- Name: expense_categories expense_categories_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.expense_categories
    ADD CONSTRAINT expense_categories_pkey PRIMARY KEY (id);


--
-- Name: failed_jobs failed_jobs_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.failed_jobs
    ADD CONSTRAINT failed_jobs_pkey PRIMARY KEY (id);


--
-- Name: failed_jobs failed_jobs_uuid_unique; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.failed_jobs
    ADD CONSTRAINT failed_jobs_uuid_unique UNIQUE (uuid);


--
-- Name: inventory_logs inventory_logs_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.inventory_logs
    ADD CONSTRAINT inventory_logs_pkey PRIMARY KEY (id);


--
-- Name: job_batches job_batches_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.job_batches
    ADD CONSTRAINT job_batches_pkey PRIMARY KEY (id);


--
-- Name: jobs jobs_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.jobs
    ADD CONSTRAINT jobs_pkey PRIMARY KEY (id);


--
-- Name: journal_entries journal_entries_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.journal_entries
    ADD CONSTRAINT journal_entries_pkey PRIMARY KEY (id);


--
-- Name: migrations migrations_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.migrations
    ADD CONSTRAINT migrations_pkey PRIMARY KEY (id);


--
-- Name: notifications notifications_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.notifications
    ADD CONSTRAINT notifications_pkey PRIMARY KEY (id);


--
-- Name: password_reset_tokens password_reset_tokens_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.password_reset_tokens
    ADD CONSTRAINT password_reset_tokens_pkey PRIMARY KEY (email);


--
-- Name: products products_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.products
    ADD CONSTRAINT products_pkey PRIMARY KEY (id);


--
-- Name: products products_sku_unique; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.products
    ADD CONSTRAINT products_sku_unique UNIQUE (sku);


--
-- Name: service_order_items service_order_items_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.service_order_items
    ADD CONSTRAINT service_order_items_pkey PRIMARY KEY (id);


--
-- Name: service_order_services service_order_services_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.service_order_services
    ADD CONSTRAINT service_order_services_pkey PRIMARY KEY (id);


--
-- Name: service_orders service_orders_invoice_code_unique; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.service_orders
    ADD CONSTRAINT service_orders_invoice_code_unique UNIQUE (invoice_code);


--
-- Name: service_orders service_orders_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.service_orders
    ADD CONSTRAINT service_orders_pkey PRIMARY KEY (id);


--
-- Name: sessions sessions_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.sessions
    ADD CONSTRAINT sessions_pkey PRIMARY KEY (id);


--
-- Name: stock_audit_locks stock_audit_locks_period_name_unique; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.stock_audit_locks
    ADD CONSTRAINT stock_audit_locks_period_name_unique UNIQUE (period_name);


--
-- Name: stock_audit_locks stock_audit_locks_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.stock_audit_locks
    ADD CONSTRAINT stock_audit_locks_pkey PRIMARY KEY (id);


--
-- Name: stock_checks stock_checks_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.stock_checks
    ADD CONSTRAINT stock_checks_pkey PRIMARY KEY (id);


--
-- Name: stock_ledgers stock_ledgers_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.stock_ledgers
    ADD CONSTRAINT stock_ledgers_pkey PRIMARY KEY (id);


--
-- Name: stock_receipt_items stock_receipt_items_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.stock_receipt_items
    ADD CONSTRAINT stock_receipt_items_pkey PRIMARY KEY (id);


--
-- Name: stock_receipts stock_receipts_document_number_unique; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.stock_receipts
    ADD CONSTRAINT stock_receipts_document_number_unique UNIQUE (document_number);


--
-- Name: stock_receipts stock_receipts_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.stock_receipts
    ADD CONSTRAINT stock_receipts_pkey PRIMARY KEY (id);


--
-- Name: suppliers suppliers_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.suppliers
    ADD CONSTRAINT suppliers_pkey PRIMARY KEY (id);


--
-- Name: technicians technicians_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.technicians
    ADD CONSTRAINT technicians_pkey PRIMARY KEY (id);


--
-- Name: transaction_items transaction_items_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.transaction_items
    ADD CONSTRAINT transaction_items_pkey PRIMARY KEY (id);


--
-- Name: transactions transactions_invoice_code_unique; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.transactions
    ADD CONSTRAINT transactions_invoice_code_unique UNIQUE (invoice_code);


--
-- Name: transactions transactions_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.transactions
    ADD CONSTRAINT transactions_pkey PRIMARY KEY (id);


--
-- Name: units units_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.units
    ADD CONSTRAINT units_pkey PRIMARY KEY (id);


--
-- Name: users users_email_unique; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.users
    ADD CONSTRAINT users_email_unique UNIQUE (email);


--
-- Name: users users_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.users
    ADD CONSTRAINT users_pkey PRIMARY KEY (id);


--
-- Name: vehicles vehicles_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.vehicles
    ADD CONSTRAINT vehicles_pkey PRIMARY KEY (id);


--
-- Name: warehouse_stocks warehouse_stocks_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.warehouse_stocks
    ADD CONSTRAINT warehouse_stocks_pkey PRIMARY KEY (id);


--
-- Name: warehouse_stocks warehouse_stocks_warehouse_id_product_id_unique; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.warehouse_stocks
    ADD CONSTRAINT warehouse_stocks_warehouse_id_product_id_unique UNIQUE (warehouse_id, product_id);


--
-- Name: warehouses warehouses_code_unique; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.warehouses
    ADD CONSTRAINT warehouses_code_unique UNIQUE (code);


--
-- Name: warehouses warehouses_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.warehouses
    ADD CONSTRAINT warehouses_pkey PRIMARY KEY (id);


--
-- Name: inventory_logs_product_created_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX inventory_logs_product_created_index ON public.inventory_logs USING btree (product_id, created_at);


--
-- Name: jobs_queue_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX jobs_queue_index ON public.jobs USING btree (queue);


--
-- Name: journal_entries_account_id_entry_date_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX journal_entries_account_id_entry_date_index ON public.journal_entries USING btree (account_id, entry_date);


--
-- Name: notifications_notifiable_type_notifiable_id_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX notifications_notifiable_type_notifiable_id_index ON public.notifications USING btree (notifiable_type, notifiable_id);


--
-- Name: products_barcode_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX products_barcode_index ON public.products USING btree (barcode);


--
-- Name: products_is_active_type_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX products_is_active_type_index ON public.products USING btree (is_active, type);


--
-- Name: products_name_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX products_name_index ON public.products USING btree (name);


--
-- Name: products_part_number_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX products_part_number_index ON public.products USING btree (part_number);


--
-- Name: products_sku_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX products_sku_index ON public.products USING btree (sku);


--
-- Name: sessions_last_activity_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX sessions_last_activity_index ON public.sessions USING btree (last_activity);


--
-- Name: sessions_user_id_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX sessions_user_id_index ON public.sessions USING btree (user_id);


--
-- Name: stock_ledgers_created_at_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX stock_ledgers_created_at_index ON public.stock_ledgers USING btree (created_at);


--
-- Name: stock_ledgers_product_id_warehouse_id_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX stock_ledgers_product_id_warehouse_id_index ON public.stock_ledgers USING btree (product_id, warehouse_id);


--
-- Name: stock_ledgers_product_warehouse_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX stock_ledgers_product_warehouse_index ON public.stock_ledgers USING btree (product_id, warehouse_id);


--
-- Name: stock_ledgers_reference_type_reference_id_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX stock_ledgers_reference_type_reference_id_index ON public.stock_ledgers USING btree (reference_type, reference_id);


--
-- Name: stock_receipts_receipt_date_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX stock_receipts_receipt_date_index ON public.stock_receipts USING btree (receipt_date);


--
-- Name: transactions_created_at_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX transactions_created_at_index ON public.transactions USING btree (created_at);


--
-- Name: transactions_customer_id_created_at_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX transactions_customer_id_created_at_index ON public.transactions USING btree (customer_id, created_at);


--
-- Name: transactions_customer_id_type_period_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX transactions_customer_id_type_period_index ON public.transactions USING btree (customer_id, type, period);


--
-- Name: transactions_invoice_code_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX transactions_invoice_code_index ON public.transactions USING btree (invoice_code);


--
-- Name: transactions_type_created_at_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX transactions_type_created_at_index ON public.transactions USING btree (type, created_at);


--
-- Name: warehouse_stocks_product_id_warehouse_id_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX warehouse_stocks_product_id_warehouse_id_index ON public.warehouse_stocks USING btree (product_id, warehouse_id);


--
-- Name: closing_periods closing_periods_closed_by_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.closing_periods
    ADD CONSTRAINT closing_periods_closed_by_foreign FOREIGN KEY (closed_by) REFERENCES public.users(id);


--
-- Name: inventory_logs inventory_logs_product_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.inventory_logs
    ADD CONSTRAINT inventory_logs_product_id_foreign FOREIGN KEY (product_id) REFERENCES public.products(id) ON DELETE CASCADE;


--
-- Name: inventory_logs inventory_logs_user_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.inventory_logs
    ADD CONSTRAINT inventory_logs_user_id_foreign FOREIGN KEY (user_id) REFERENCES public.users(id);


--
-- Name: journal_entries journal_entries_account_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.journal_entries
    ADD CONSTRAINT journal_entries_account_id_foreign FOREIGN KEY (account_id) REFERENCES public.accounts(id);


--
-- Name: journal_entries journal_entries_transaction_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.journal_entries
    ADD CONSTRAINT journal_entries_transaction_id_foreign FOREIGN KEY (transaction_id) REFERENCES public.transactions(id) ON DELETE CASCADE;


--
-- Name: products products_brand_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.products
    ADD CONSTRAINT products_brand_id_foreign FOREIGN KEY (brand_id) REFERENCES public.brands(id) ON DELETE SET NULL;


--
-- Name: products products_category_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.products
    ADD CONSTRAINT products_category_id_foreign FOREIGN KEY (category_id) REFERENCES public.categories(id) ON DELETE CASCADE;


--
-- Name: products products_supplier_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.products
    ADD CONSTRAINT products_supplier_id_foreign FOREIGN KEY (supplier_id) REFERENCES public.suppliers(id) ON DELETE SET NULL;


--
-- Name: products products_unit_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.products
    ADD CONSTRAINT products_unit_id_foreign FOREIGN KEY (unit_id) REFERENCES public.units(id);


--
-- Name: service_order_items service_order_items_product_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.service_order_items
    ADD CONSTRAINT service_order_items_product_id_foreign FOREIGN KEY (product_id) REFERENCES public.products(id) ON DELETE SET NULL;


--
-- Name: service_order_items service_order_items_service_order_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.service_order_items
    ADD CONSTRAINT service_order_items_service_order_id_foreign FOREIGN KEY (service_order_id) REFERENCES public.service_orders(id) ON DELETE CASCADE;


--
-- Name: service_order_services service_order_services_service_order_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.service_order_services
    ADD CONSTRAINT service_order_services_service_order_id_foreign FOREIGN KEY (service_order_id) REFERENCES public.service_orders(id) ON DELETE CASCADE;


--
-- Name: service_order_services service_order_services_technician_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.service_order_services
    ADD CONSTRAINT service_order_services_technician_id_foreign FOREIGN KEY (technician_id) REFERENCES public.technicians(id) ON DELETE SET NULL;


--
-- Name: service_orders service_orders_customer_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.service_orders
    ADD CONSTRAINT service_orders_customer_id_foreign FOREIGN KEY (customer_id) REFERENCES public.customers(id);


--
-- Name: service_orders service_orders_technician_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.service_orders
    ADD CONSTRAINT service_orders_technician_id_foreign FOREIGN KEY (technician_id) REFERENCES public.technicians(id);


--
-- Name: service_orders service_orders_user_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.service_orders
    ADD CONSTRAINT service_orders_user_id_foreign FOREIGN KEY (user_id) REFERENCES public.users(id);


--
-- Name: service_orders service_orders_vehicle_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.service_orders
    ADD CONSTRAINT service_orders_vehicle_id_foreign FOREIGN KEY (vehicle_id) REFERENCES public.vehicles(id);


--
-- Name: stock_audit_locks stock_audit_locks_locked_by_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.stock_audit_locks
    ADD CONSTRAINT stock_audit_locks_locked_by_foreign FOREIGN KEY (locked_by) REFERENCES public.users(id);


--
-- Name: stock_checks stock_checks_product_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.stock_checks
    ADD CONSTRAINT stock_checks_product_id_foreign FOREIGN KEY (product_id) REFERENCES public.products(id) ON DELETE CASCADE;


--
-- Name: stock_checks stock_checks_user_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.stock_checks
    ADD CONSTRAINT stock_checks_user_id_foreign FOREIGN KEY (user_id) REFERENCES public.users(id);


--
-- Name: stock_ledgers stock_ledgers_product_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.stock_ledgers
    ADD CONSTRAINT stock_ledgers_product_id_foreign FOREIGN KEY (product_id) REFERENCES public.products(id) ON DELETE CASCADE;


--
-- Name: stock_ledgers stock_ledgers_user_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.stock_ledgers
    ADD CONSTRAINT stock_ledgers_user_id_foreign FOREIGN KEY (user_id) REFERENCES public.users(id) ON DELETE SET NULL;


--
-- Name: stock_ledgers stock_ledgers_warehouse_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.stock_ledgers
    ADD CONSTRAINT stock_ledgers_warehouse_id_foreign FOREIGN KEY (warehouse_id) REFERENCES public.warehouses(id) ON DELETE CASCADE;


--
-- Name: stock_receipt_items stock_receipt_items_product_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.stock_receipt_items
    ADD CONSTRAINT stock_receipt_items_product_id_foreign FOREIGN KEY (product_id) REFERENCES public.products(id) ON DELETE CASCADE;


--
-- Name: stock_receipt_items stock_receipt_items_stock_receipt_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.stock_receipt_items
    ADD CONSTRAINT stock_receipt_items_stock_receipt_id_foreign FOREIGN KEY (stock_receipt_id) REFERENCES public.stock_receipts(id) ON DELETE CASCADE;


--
-- Name: stock_receipts stock_receipts_created_by_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.stock_receipts
    ADD CONSTRAINT stock_receipts_created_by_foreign FOREIGN KEY (created_by) REFERENCES public.users(id) ON DELETE SET NULL;


--
-- Name: stock_receipts stock_receipts_supplier_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.stock_receipts
    ADD CONSTRAINT stock_receipts_supplier_id_foreign FOREIGN KEY (supplier_id) REFERENCES public.suppliers(id) ON DELETE SET NULL;


--
-- Name: stock_receipts stock_receipts_warehouse_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.stock_receipts
    ADD CONSTRAINT stock_receipts_warehouse_id_foreign FOREIGN KEY (warehouse_id) REFERENCES public.warehouses(id) ON DELETE CASCADE;


--
-- Name: transaction_items transaction_items_executor_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.transaction_items
    ADD CONSTRAINT transaction_items_executor_id_foreign FOREIGN KEY (executor_id) REFERENCES public.users(id) ON DELETE SET NULL;


--
-- Name: transaction_items transaction_items_product_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.transaction_items
    ADD CONSTRAINT transaction_items_product_id_foreign FOREIGN KEY (product_id) REFERENCES public.products(id) ON DELETE SET NULL;


--
-- Name: transaction_items transaction_items_transaction_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.transaction_items
    ADD CONSTRAINT transaction_items_transaction_id_foreign FOREIGN KEY (transaction_id) REFERENCES public.transactions(id) ON DELETE CASCADE;


--
-- Name: transactions transactions_customer_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.transactions
    ADD CONSTRAINT transactions_customer_id_foreign FOREIGN KEY (customer_id) REFERENCES public.customers(id) ON DELETE SET NULL;


--
-- Name: transactions transactions_user_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.transactions
    ADD CONSTRAINT transactions_user_id_foreign FOREIGN KEY (user_id) REFERENCES public.users(id);


--
-- Name: vehicles vehicles_customer_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.vehicles
    ADD CONSTRAINT vehicles_customer_id_foreign FOREIGN KEY (customer_id) REFERENCES public.customers(id) ON DELETE CASCADE;


--
-- Name: warehouse_stocks warehouse_stocks_product_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.warehouse_stocks
    ADD CONSTRAINT warehouse_stocks_product_id_foreign FOREIGN KEY (product_id) REFERENCES public.products(id) ON DELETE CASCADE;


--
-- Name: warehouse_stocks warehouse_stocks_warehouse_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.warehouse_stocks
    ADD CONSTRAINT warehouse_stocks_warehouse_id_foreign FOREIGN KEY (warehouse_id) REFERENCES public.warehouses(id) ON DELETE CASCADE;


--
-- PostgreSQL database dump complete
--

\unrestrict jlF4kVuwcZOhylscxzhuCNo4O2sLec52YeknjQrX9fk5A2r9CGDazMmNj6JeOti

