<?php
class Barang {
    public const KATEGORI = ['Elektronik', 'Komputer', 'Hand Phone'];

    public function __construct(private Database $db) {}

    // Filter pencarian + pagination
    public function paginate(string $q, string $kategori, int $page, int $limit = 6): array {
        $where = ' WHERE nama LIKE ?';
        $params = ["%$q%"];
        if ($kategori !== '') { $where .= ' AND kategori = ?'; $params[] = $kategori; }

        $total = (int)$this->db->query("SELECT COUNT(*) FROM barang$where", $params)->fetchColumn();
        $pages = max(1, (int)ceil($total / $limit));
        $page = min(max(1, $page), $pages);
        $offset = ($page - 1) * $limit;
        $rows = $this->db->query("SELECT * FROM barang$where ORDER BY id DESC LIMIT $limit OFFSET $offset", $params)->fetchAll();

        return compact('rows', 'total', 'pages', 'page');
    }

    public function find(int $id): array|false {
        return $this->db->query('SELECT * FROM barang WHERE id = ?', [$id])->fetch();
    }

    public function save(array $d, int $id = 0): void {
        $v = [$d['nama'], $d['kategori'], $d['harga_beli'], $d['harga_jual'], $d['stok'], $d['gambar']];
        if ($id) {
            $this->db->query('UPDATE barang SET nama=?, kategori=?, harga_beli=?, harga_jual=?, stok=?, gambar=? WHERE id=?', [...$v, $id]);
        } else {
            $this->db->query('INSERT INTO barang (nama,kategori,harga_beli,harga_jual,stok,gambar) VALUES (?,?,?,?,?,?)', $v);
        }
    }

    public function delete(int $id): void {
        $this->db->query('DELETE FROM barang WHERE id = ?', [$id]);
    }
}
