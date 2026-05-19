<?php

namespace App\Models;

use CodeIgniter\Model;

class ProdukModel extends Model
{
    protected $table            = 'produk';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useTimestamps    = true;

    // Daftarkan kolom-kolom yang boleh dimanipulasi
    protected $allowedFields    = ['nama_produk', 'harga', 'stok'];
}