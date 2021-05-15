<?php

class Config {
    public static array $regex = [
        'username' => '^[A-Za-z_][A-Za-z_0-9]{2,23}$',
        'password' => '^.{8,1024}$',
        'name' => '^(\\p{L}|[ ,.\'\\-0-9]){1,64}$',
    ];
    public static int $upcomingNotificationsMaxTime = 15 * 60;
}