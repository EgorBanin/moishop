begin;

create table if not exists items (
    id serial primary key,
    name text not null,
    description text not null,
    photos jsonb not null,
    price jsonb not null,
    ct timestamptz not null,
    ut timestamptz not null
);

create table if not exists categories (
    id serial primary key,
    parent_id int not null,
    name text not null,
    slug text not null unique,
    sort int not null,
    is_active boolean not null
);

create index if not exists categories_parent_sort on categories (parent_id, sort);


create table if not exists category_items (
    category_id int not null,
    item_id int not null,
    popularity int not null,
    price int not null,
    sort int not null,
    is_active boolean not null,
    primary key (category_id, item_id)
);

create index if not exists category_popularity on category_items (category_id, popularity);
create index if not exists category_price on category_items (category_id, price);
create index if not exists category_sort on category_items (category_id, sort);

create table if not exists admins (
    id serial primary key,
    username text not null unique,
    password text not null,
    email text not null unique,
    ct timestamptz not null,
    ut timestamptz not null
);

commit;