<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') $barang->delete($id);
redirect('');
