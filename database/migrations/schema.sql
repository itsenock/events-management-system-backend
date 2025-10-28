-- DO NOT MODIFY THIS FILE IN PRODUCTION DIRECTLY. Create new migrations for future changes.

-- ======================
-- Core system tables
-- ======================

create table if not exists migrations (
    id serial primary key,
    migration varchar(255) not null,
    batch integer not null
);

create table if not exists personal_access_tokens (
    id bigserial primary key,
    tokenable_type varchar(255) not null,
    tokenable_id bigint not null,
    name varchar(255) not null,
    token varchar(64) not null unique,
    abilities text,
    last_used_at timestamp(0),
    expires_at timestamp(0),
    created_at timestamp(0),
    updated_at timestamp(0)
);

create index if not exists personal_access_tokens_tokenable_type_tokenable_id_index
    on personal_access_tokens (tokenable_type, tokenable_id);

create table if not exists password_reset_tokens (
    id bigint generated always as identity primary key,
    email varchar(255) not null,
    token varchar(255) not null,
    created_at timestamp,
    updated_at timestamp,
    deleted_at timestamp
);

create index if not exists password_reset_tokens_email_index
    on password_reset_tokens (email);

create index if not exists password_reset_tokens_token_index
    on password_reset_tokens (token);

create table if not exists failed_jobs (
    id bigint generated always as identity primary key,
    uuid varchar(255) not null unique,
    connection text not null,
    queue text not null,
    payload text not null,
    exception text not null,
    failed_at timestamp(0) default CURRENT_TIMESTAMP not null
);

-- ======================
-- Accounts and roles
-- ======================

create table if not exists accounts (
    id bigint generated always as identity primary key,
    name varchar not null,
    email varchar not null,
    currency_code varchar(3) default 'USD' not null,
    timezone varchar(255),
    created_at timestamp,
    updated_at timestamp,
    deleted_at timestamp,
    stripe_account_id varchar(50),
    short_id varchar(20) not null,
    stripe_connect_setup_complete boolean default false,
    account_verified_at timestamp
);

create table if not exists roles (
    id bigint generated always as identity primary key,
    name varchar,
    permissions jsonb not null,
    account_id bigint,
    foreign key (account_id) references accounts(id)
);

-- ======================
-- Users
-- ======================

create table if not exists users (
    id bigint generated always as identity primary key,
    email varchar(255) not null,
    email_verified_at timestamp(0),
    password varchar(255) not null,
    remember_token varchar(100),
    created_at timestamp(0),
    updated_at timestamp(0),
    deleted_at timestamp,
    first_name varchar not null,
    last_name varchar,
    pending_email varchar,
    timezone varchar not null
);

-- ======================
-- Event logs
-- ======================

create table if not exists event_logs (
    id bigint generated always as identity primary key,
    user_id bigint not null,
    type varchar(255) not null,
    entity_id bigint not null,
    entity_type bigint not null,
    ip_address varchar,
    user_agent varchar,
    data jsonb,
    created_at timestamp not null,
    updated_at timestamp,
    deleted_at timestamp,
    foreign key (user_id) references users(id)
);

-- ======================
-- Organizers
-- ======================

create table if not exists organizers (
    id bigint generated always as identity primary key,
    account_id bigint not null,
    name varchar(255) not null,
    email varchar(255) not null,
    phone varchar(20),
    website varchar(255),
    description text,
    created_at timestamp not null,
    updated_at timestamp not null,
    deleted_at timestamp,
    currency varchar(3) default 'USD' not null,
    timezone varchar(255) not null,
    foreign key (account_id) references accounts(id)
);

-- ======================
-- Events
-- ======================

create table if not exists events (
    id bigint generated always as identity primary key,
    title varchar(255) not null,
    account_id bigint not null,
    user_id bigint not null,
    start_date timestamp,
    end_date timestamp,
    description text,
    status varchar,
    location_details jsonb,
    currency varchar(3) default 'USD' not null,
    timezone varchar,
    attributes jsonb,
    created_at timestamp not null,
    updated_at timestamp not null,
    deleted_at timestamp,
    location varchar(255),
    organizer_id bigint,
    short_id varchar(32) not null,
    ticket_quantity_available integer,
    foreign key (account_id) references accounts(id) on update cascade on delete cascade,
    foreign key (user_id) references users(id) on delete cascade,
    foreign key (organizer_id) references organizers(id)
);

-- ======================
-- Tickets
-- ======================

create table if not exists tickets (
    id bigint generated always as identity primary key,
    title varchar(255) not null,
    event_id bigint not null,
    sale_start_date timestamp,
    sale_end_date timestamp,
    max_per_order integer,
    min_per_order integer,
    description text,
    sales_volume numeric(14, 2) default 0.00 not null,
    sales_tax_volume numeric(14, 2) default 0.00 not null,
    hide_before_sale_start_date boolean default false not null,
    hide_after_sale_end_date boolean default false not null,
    hide_when_sold_out boolean default false not null,
    show_quantity_remaining boolean default false not null,
    is_hidden_without_promo_code boolean default false not null,
    "order" integer not null,
    created_at timestamp not null,
    updated_at timestamp,
    deleted_at timestamp,
    type varchar(20) default 'PAID' not null,
    is_hidden boolean default false,
    foreign key (event_id) references events(id) on delete cascade
);

-- ======================
-- Promo codes
-- ======================

create table if not exists promo_codes (
    id bigint generated always as identity primary key,
    code varchar(50) not null,
    discount numeric(14, 2) default 0.00 not null,
    applicable_ticket_ids jsonb,
    expiry_date timestamp with time zone,
    event_id bigint not null,
    discount_type varchar,
    attendee_usage_count integer default 0 not null,
    order_usage_count integer default 0 not null,
    max_allowed_usages integer,
    created_at timestamp not null,
    updated_at timestamp,
    deleted_at timestamp,
    foreign key (event_id) references events(id)
);

-- ======================
-- Orders
-- ======================

create table if not exists orders (
    id bigint generated always as identity primary key,
    short_id varchar(20) not null,
    event_id bigint not null,
    promo_code_id bigint,
    total_before_additions numeric(14, 2) default 0.00 not null,
    total_refunded numeric(14, 2) default 0.00 not null,
    total_gross numeric(14, 2) default 0.00 not null,
    currency varchar(3) not null,
    first_name varchar(50),
    last_name varchar(50),
    email varchar(255),
    status varchar not null,
    payment_status varchar,
    refund_status varchar,
    reserved_until timestamp(0),
    is_manually_created boolean default false not null,
    session_id varchar(40),
    public_id varchar not null unique,
    point_in_time_data jsonb,
    payment_gateway varchar,
    promo_code varchar,
    address jsonb,
    created_at timestamp not null,
    updated_at timestamp,
    deleted_at timestamp,
    taxes_and_fees_rollup jsonb,
    total_tax numeric(14, 2) default 0.00 not null,
    total_fee numeric(14, 2) default 0.00 not null,
    foreign key (event_id) references events(id),
    foreign key (promo_code_id) references promo_codes(id)
);

-- ======================
-- Order Items (fixed: removed ticket_price_id)
-- ======================

create table if not exists order_items (
    id bigint generated always as identity primary key,
    total_before_additions numeric(14, 2) not null,
    quantity integer not null,
    order_id bigint not null,
    ticket_id bigint not null,
    item_name varchar,
    price numeric(14, 2) not null,
    price_before_discount numeric(14, 2),
    deleted_at timestamp,
    total_tax numeric(14, 2) default 0.00 not null,
    total_gross numeric(14, 2),
    total_service_fee numeric(14, 2) default 0.00,
    taxes_and_fees_rollup jsonb,
    foreign key (order_id) references orders(id) on delete cascade,
    foreign key (ticket_id) references tickets(id)
);

-- ======================
-- Attendees (fixed: removed ticket_price_id)
-- ======================

create table if not exists attendees (
    id bigint generated always as identity primary key,
    short_id varchar not null,
    first_name varchar(255) default '' not null,
    last_name varchar(255) default '' not null,
    email varchar(255) not null,
    order_id bigint not null,
    ticket_id bigint not null,
    event_id bigint not null,
    public_id varchar not null,
    status varchar(20) not null,
    checked_in_by bigint,
    checked_in_at timestamp,
    checked_out_by bigint,
    created_at timestamp not null,
    updated_at timestamp not null,
    deleted_at timestamp,
    foreign key (order_id) references orders(id) on delete cascade,
    foreign key (ticket_id) references tickets(id) on delete cascade,
    foreign key (event_id) references events(id) on delete cascade,
    foreign key (checked_in_by) references users(id) on delete cascade,
    foreign key (checked_out_by) references users(id)
);

-- ======================
-- Questions & Answers
-- ======================

create table if not exists questions (
    id bigint generated always as identity primary key,
    event_id bigint not null,
    title text not null,
    required boolean default false not null,
    type varchar,
    options jsonb,
    belongs_to varchar not null,
    created_at timestamp not null,
    updated_at timestamp not null,
    deleted_at timestamp,
    "order" integer default 1 not null,
    is_hidden boolean default false not null,
    foreign key (event_id) references events(id)
);

create table if not exists question_answers (
    id bigint generated always as identity primary key,
    question_id bigint not null,
    order_id bigint not null,
    attendee_id bigint,
    ticket_id bigint,
    created_at timestamp not null,
    updated_at timestamp not null,
    deleted_at timestamp,
    answer jsonb,
    foreign key (question_id) references questions(id),
    foreign key (order_id) references orders(id),
    foreign key (attendee_id) references attendees(id),
    foreign key (ticket_id) references tickets(id)
);

-- ======================
-- Ticket Questions
-- ======================

create table if not exists ticket_questions (
    id serial primary key,
    ticket_id bigint not null,
    question_id bigint not null,
    deleted_at timestamp,
    foreign key (ticket_id) references tickets(id) on delete cascade,
    foreign key (question_id) references questions(id) on delete cascade
);

create unique index if not exists idx_ticket_questions_active
    on ticket_questions (ticket_id, question_id)
    where (deleted_at IS NULL);

-- ======================
-- Event Settings
-- ======================

create table if not exists event_settings (
    id bigint generated always as identity primary key,
    pre_checkout_message text,
    post_checkout_message text,
    ticket_page_message text,
    continue_button_text varchar(100),
    email_footer_message text,
    support_email varchar(255),
    event_id bigint not null,
    created_at timestamp not null,
    updated_at timestamp not null,
    deleted_at timestamp,
    require_attendee_details boolean default true not null,
    order_timeout_in_minutes integer default 15 not null,
    website_url varchar(400),
    maps_url varchar(400),
    homepage_background_color varchar(20),
    homepage_primary_text_color varchar(20),
    homepage_primary_color varchar(20),
    homepage_secondary_text_color varchar(20),
    homepage_secondary_color varchar(20),
    location_details jsonb,
    online_event_connection_details text,
    is_online_event boolean default false not null,
    allow_search_engine_indexing boolean default true not null,
    seo_title varchar(255),
    seo_description varchar(255),
    social_media_handles jsonb,
    show_social_media_handles boolean,
    seo_keywords varchar(255),
    notify_organizer_of_new_orders boolean default true not null,
    price_display_mode varchar(255) default 'INCLUSIVE' not null,
    hide_getting_started_page boolean default false not null,
    show_share_buttons boolean default true not null,
    foreign key (event_id) references events(id) on delete cascade,
    constraint event_settings_price_display_mode_check
        check (price_display_mode IN ('INCLUSIVE', 'EXCLUSIVE'))
);

create index if not exists event_settings_event_id_index
    on event_settings (event_id);

-- ======================
-- Account Users
-- ======================

create table if not exists account_users (
    id bigint generated always as identity primary key,
    account_id bigint not null,
    user_id bigint not null,
    role varchar(100),
    created_at timestamp default now(),
    deleted_at timestamp,
    updated_at timestamp,
    is_account_owner boolean default false not null,
    invited_by_user_id bigint,
    last_login_at timestamp,
    status varchar(40) default 'INVITED' not null,
    unique (account_id, user_id, role),
    foreign key (account_id) references accounts(id) on delete cascade,
    foreign key (user_id) references users(id) on delete cascade
);
