<?php

namespace Jackpot\Lottery;

/**
 * The Admin Class
 */
class Admin
{

    public function __construct()
    {
        new Admin\Menu();
        new Admin\Lottery();
        new Admin\Functions();
        new Admin\Ajax();
    }
}