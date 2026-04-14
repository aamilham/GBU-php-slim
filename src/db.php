<?php

use MongoDB\Client;
//koneksi database simple saja menggunakan class dan pemanggilan url mongodb
//untuk kebutuhan pengecekan, url tidak saya masukkan ke dalam .env, karena ini hanya untuk kebutuhan testing saja, dan tidak akan digunakan di production
class Database {
    public static function connect() {
        $mongoClient = new Client("mongodb://127.0.0.1:27017");
        
        return $mongoClient->{'db-crud-gbu'};
    }
}