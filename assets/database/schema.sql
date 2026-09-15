create database vt4me;
use vt4me;

-- categories of best event e.g best photographer, cake designer etc
create table categories(
    cat_id int not null primary key auto_increment,
    cat_name varchar(100) not null,
    cat_desc varchar(500) not null,
    cat_tag varchar(3) not null
);

-- norminies who will be voted for
create table candidates(
    cand_id int not null primary key auto_increment,
    cand_cat_name varchar(100) not null, -- identification for category tb
    cand_cat_id int not null, -- identification for category tb
    cand_name varchar(60) not null,
    cand_role varchar(8) not null
);

-- users who will vote
create table users(
    user_id int not null primary key auto_increment,
    first_name varchar(30) not null,
    last_name varchar(30) not null,
    email_address varchar(50) not null,
    phone_number varchar(12) not null,
    password varchar(200) not null,
    isAgreed varchar(1) not null
);

create table votes(
    voter_id varchar(60) not null, -- a voter is a user from users tb
    voted_cand_id int not null,
    voted_cand_name varchar(100), -- identification for candidates name
    voted_cand_cat_name varchar(100)
);
alter table votes add column cast_at timestamp not null default current_timestamp;


create table rate_limits(
  id int not null primary key auto_increment,
  ip_address varchar(120) not null, -- stores "user:<email>" for logged-in requests, "ip:<address>" otherwise
  request_count int not null default 1,       -- sustained tier
  window_start timestamp not null default current_timestamp,
  burst_count int not null default 1,         -- burst tier
  burst_window_start timestamp not null default current_timestamp,
  blocked_until timestamp null,
  unique key uniq_ip (ip_address)
);

create table payments(
  payment_id int not null primary key auto_increment,
  reference varchar(60) not null,          -- e.g. "ref-1721838273123", generated client-side
  user_email varchar(50) not null,         -- ties back to users.email_address
  first_name varchar(30) not null,
  last_name varchar(30) not null,
  phone_number varchar(12) not null,
  amount_usd decimal(10,2) not null,       -- CLIENT_AMOUNT_PAYMENT at time of checkout
  amount_zmw decimal(10,2) not null,       -- amount actually charged, after exchange rate
  currency varchar(5) not null default 'ZMW',
  status varchar(20) not null default 'pending', -- pending / successful / failed
  provider varchar(20) not null default 'lenco',
  provider_reference varchar(100) null,    -- Lenco's own transaction id, once confirmed
  created_at timestamp not null default current_timestamp,
  updated_at timestamp not null default current_timestamp on update current_timestamp,
  unique key uniq_reference (reference)
);

-- Tracks password reset requests. A token is single-use and time-limited so a
-- leaked/old reset link can't be used to take over an account later.
create table password_resets(
  reset_id int not null primary key auto_increment,
  user_email varchar(50) not null,
  token varchar(64) not null,
  expires_at timestamp not null,
  used varchar(1) not null default '0',
  created_at timestamp not null default current_timestamp,
  unique key uniq_token (token)
);