<?php
declare(strict_types=1);

trait Timestampable
{
    public function stamp(): string
    {
        return 'Generated on ' . date('Y-m-d H:i:s');
    }
}