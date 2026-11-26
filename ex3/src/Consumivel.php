<?php

namespace App;

interface Consumivel
{
    public function usar(Aventureiro $aventureiro): bool;
}