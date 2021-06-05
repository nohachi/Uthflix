create table if not exists users(
    id int auto_increment,
    username varchar(24) unique not null,
    password varchar(60) not null,
    name varchar(255) not null,
    role int not null default 0,
    banned int not null default 0,
    primary key (id)
);

create table if not exists entries(
    id int auto_increment,
    name varchar(255) unique not null,
    company_id int not null,
    episodes int,
    seasons int,
    duration int not null,
    description varchar(4000) not null,
    release_year int not null,
    primary key (id),
    foreign key (company_id) references users (id) on delete cascade on update cascade
);

create table if not exists categories(
    id int auto_increment, 
    name varchar(64) unique not null, 
    primary key (id)
);

create table if not exists contributors(
    id int auto_increment, 
    name varchar(255) unique not null, 
    primary key (id) 
);

create table if not exists comments(
    id int auto_increment,
    entry_id int not null,
    user_id int not null,
    episode int,
    rating float,
    comment varchar(10000),
    primary key (id),
    foreign key (entry_id) references entries(id) on delete cascade on update cascade,
    foreign key (user_id) references users(id) on delete cascade on update cascade
);


create table if not exists entries_contributors(
    id int auto_increment,
    entry_id int not null,
    contributor_id int not null,
    type varchar(64),
    primary key (id),
    foreign key (entry_id) references entries(id) on delete cascade on update cascade,
    foreign key (contributor_id) references contributors(id) on delete cascade on update cascade
);

create table if not exists entries_categories(
    id int auto_increment,
    entry_id int not null,
    category_id int not null,
    primary key (id),
    foreign key (entry_id) references entries(id) on delete cascade on update cascade,
    foreign key (category_id) references categories(id) on delete cascade on update cascade
);

create table if not exists notifications(
    id int auto_increment,
    user_id int not null,
    entry_id int not null,
    watch_date int not null,
    primary key (id),
    foreign key (user_id) references users(id) on delete cascade on update cascade,
    foreign key (entry_id) references entries(id) on delete cascade on update cascade
);
    
create table if not exists favourites(
    id int auto_increment,
    user_id int not null,
    entry_id int not null,
    primary key (id),
    foreign key (user_id) references users(id) on delete cascade on update cascade,
    foreign key (entry_id) references entries(id) on delete cascade on update cascade
);
    
    
    
