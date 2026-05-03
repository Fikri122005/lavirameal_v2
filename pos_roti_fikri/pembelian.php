<?php
require_once 'config/config.php';
requireRole(['admin', 'gudang']);

require_once 'models/Pembelian.php';
require_once 'models/Vendor.php';
require_once 'models/Barang.php';

$database = new Database();
$db = $database->getConnection();

$pembelian = new Pembelian($db);
$vendor = new Vendor($db);
$barang = new Barang($db);

$message = '';
$message_type = '';

// Handle form submission
if ($_POST) {
    if (isset($_POST['action'])) {
        switch ($_POST['action']) {
            case 'create':
                try {
                    $db->beginTransaction();

                    // Create pembelian record
                    $pembelian->no_faktur = $pembelian->generateNoFaktur();
                    $pembelian->vendor_id = sanitizeInput($_POST['vendor_id']);
                    $pembelian->user_id = $_SESSION['user_id'];
                    $pembelian->total_harga = sanitizeInput($_POST['total_harga']);
                    $pembelian->tanggal_pembelian = sanitizeInput($_POST['tanggal_pembelian']);
                    $pembelian->status = 'pending';

                    $pembelian_id = $pembelian->create();

                    if (!$pembelian_id) {
                        throw new Exception('Gagal membuat pembelian');
                    }

                    // Process detail pembelian
                    $items = json_decode($_POST['items'], true);
                    foreach ($items as $item) {
                        // Insert detail pembelian
                        $detail_query = "INSERT INTO detail_pembelian (pembelian_id, barang_id, jumlah, harga_satuan, subtotal) 
                                         VALUES (:pembelian_id, :barang_id, :jumlah, :harga_satuan, :subtotal)";
                        $detail_stmt = $db->prepare($detail_query);
                        $detail_stmt->bindParam(':pembelian_id', $pembelian_id);
                        $detail_stmt->bindParam(':barang_id', $item['id']);
                        $detail_stmt->bindParam(':jumlah', $item['quantity']);
                        $detail_stmt->bindParam(':harga_satuan', $item['price']);
                        $detail_stmt->bindParam(':subtotal', $item['subtotal']);

                        if (!$detail_stmt->execute()) {
                            throw new Exception('Gagal menyimpan detail pembelian');
                        }
                    }

                    $db->commit();
                    $message = 'Pembelian berhasil ditambahkan!';
                    $message_type = 'success';

                }
                catch (Exception $e) {
                    $db->rollBack();
                    $message = 'Error: ' . $e->getMessage();
                    $message_type = 'error';
                }
                break;

            case 'complete':
                $pembelian_id = sanitizeInput($_POST['id']);

                try {
                    $db->beginTransaction();

                    // Update status to completed
                    $pembelian->updateStatus($pembelian_id, 'completed');

                    // Update stock
                    $detail_stmt = $pembelian->getDetailPembelian($pembelian_id);
                    while ($row = $detail_stmt->fetch(PDO::FETCH_ASSOC)) {
                        $barang->updateStok($row['barang_id'], $row['jumlah']);
                    }

                    $db->commit();
                    $message = 'Pembelian berhasil diselesaikan!';
                    $message_type = 'success';

                }
                catch (Exception $e) {
                    $db->rollBack();
                    $message = 'Error: ' . $e->getMessage();
                    $message_type = 'error';
                }
                break;
        }
    }
}

// Get all pembelian
$stmt = $pembelian->readAll();

// Get all vendor for dropdown
$vendor_stmt = $vendor->readAll();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pembelian - <?php echo APP_NAME; ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/dynamic.php">
    <style>
        .pembelian-card {
            background: #fff;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
            margin-bottom: 30px;
        }

        .pembelian-header-title {
            font-size: 20px;
            font-weight: 700;
            color: #1a202c;
            margin-bottom: 25px;
        }

        .form-grid-pembelian {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-bottom: 25px;
        }

        .form-group-stack {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .form-group-stack label {
            font-size: 13px;
            font-weight: 600;
            color: #4a5568;
            text-transform: capitalize;
        }

        .form-group-stack input, 
        .form-group-stack select {
            padding: 10px 15px;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            font-size: 14px;
            background-color: #f8fafc;
            transition: all 0.2s;
        }

        .form-group-stack input:focus, 
        .form-group-stack select:focus {
            border-color: var(--color-primary);
            background-color: #fff;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
            outline: none;
        }

        .items-section-label {
            display: block;
            font-size: 14px;
            font-weight: 700;
            color: #2d3748;
            margin-bottom: 15px;
            padding-top: 10px;
        }

        .item-row-grid {
            display: grid;
            grid-template-columns: 3fr 1fr 1fr 1.5fr 100px;
            gap: 15px;
            margin-bottom: 15px;
            align-items: center;
        }

        .item-row-input {
            padding: 10px 15px;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            font-size: 14px;
            width: 100%;
            background-color: #fff;
        }

        .item-row-select {
            padding: 10px 15px;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            font-size: 14px;
            width: 100%;
            background-color: #fff;
        }

        /* Redesigning buttons to Brown as requested */
        .btn-add-item {
            background-color: #8b5e3c; /* Professional Brown */
            color: white;
            padding: 8px 16px;
            border-radius: 6px;
            font-weight: 600;
            border: none;
            cursor: pointer;
            font-size: 13px;
            margin-bottom: 20px;
            transition: background 0.2s;
        }

        .btn-add-item:hover {
            background-color: #704214;
        }

        .btn-remove-item {
            background-color: #5d4037; /* Darker Brown */
            color: white;
            padding: 10px;
            border-radius: 8px;
            font-weight: 600;
            border: none;
            cursor: pointer;
            font-size: 13px;
            height: 100%;
            transition: background 0.2s;
        }

        .btn-remove-item:hover {
            background-color: #4e342e;
        }

        .total-container {
            margin-top: 20px;
            margin-bottom: 30px;
        }

        .total-display-box {
            width: 100%;
            padding: 15px;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            background-color: #fff;
            font-size: 18px;
            font-weight: 800;
            color: #2d3748;
        }

        .btn-save-pembelian {
            background: linear-gradient(135deg, #8b5e3c 0%, #5d4037 100%); /* Unified Brown Theme */
            color: white;
            padding: 12px 24px;
            border-radius: 8px;
            font-weight: 700;
            border: none;
            cursor: pointer;
            font-size: 14px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
        }

        .btn-save-pembelian:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.2);
            background: linear-gradient(135deg, #a67c52 0%, #704214 100%);
        }

        .btn-save-pembelian:active {
            transform: translateY(0);
        }

        button:hover {
            opacity: 0.95;
        }
    </style>
</head>
<body>
    <div class="main-container">
        <!-- Sidebar -->
       <?php
$role = $_SESSION['user_role'];
require_once 'sidebar.php'; ?>

        <!-- Main Content -->
        <main class="main-content">
            <!-- Top Navigation -->
            <header class="top-nav">
                <h1>Pembelian barang</h1>
                <div class="user-info">
                    <div class="user-avatar">
                        <?php echo strtoupper(substr($_SESSION['nama_lengkap'], 0, 1)); ?>
                    </div>
                    <div class="user-details">
                        <div class="user-name"><?php echo $_SESSION['nama_lengkap']; ?></div>
                        <div class="user-role"><?php echo ucfirst($_SESSION['user_role']); ?></div>
                    </div>
                </div>
            </header>

            <!-- Content -->
            <div class="content">
                <?php if ($message): ?>
                    <div class="alert alert-<?php echo $message_type; ?>">
                        <?php echo $message; ?>
                    </div>
                <?php
endif; ?>

                <!-- Redesigned Pembelian Form -->
                <div class="pembelian-card">
                    <h2 class="pembelian-header-title">Tambah Pembelian Baru</h2>
                    <form method="POST" id="pembelianForm">
                        <input type="hidden" name="action" value="create">
                        <input type="hidden" name="items" id="itemsInput">
                        <input type="hidden" name="total_harga" id="totalHargaInput">
                        
                        <div class="form-grid-pembelian">
                            <div class="form-group-stack">
                                <label for="vendor_id">vendor</label>
                                <select id="vendor_id" name="vendor_id" required>
                                    <option value="">Pilih vendor</option>
                                    <?php while ($row = $vendor_stmt->fetch(PDO::FETCH_ASSOC)): ?>
                                        <option value="<?php echo $row['id']; ?>"><?php echo $row['nama_vendor']; ?></option>
                                    <?php
endwhile; ?>
                                </select>
                            </div>
                            <div class="form-group-stack">
                                <label for="tanggal_pembelian">Tanggal Pembelian</label>
                                <input type="date" id="tanggal_pembelian" name="tanggal_pembelian" 
                                       value="<?php echo date('Y-m-d'); ?>" required>
                            </div>
                        </div>

                        <!-- Items Section -->
                        <div>
                            <span class="items-section-label">Items Pembelian</span>
                            <div id="itemsContainer">
                                <div class="item-row-grid">
                                    <select class="item-row-select barang-select" onchange="loadbarangInfo(this)">
                                        <option value="">Pilih barang</option>
                                        <?php
$barang_stmt = $barang->readAll();
while ($row = $barang_stmt->fetch(PDO::FETCH_ASSOC)):
?>
                                            <option value="<?php echo $row['id']; ?>" 
                                                    data-harga="<?php echo $row['harga_beli']; ?>"
                                                    data-nama="<?php echo $row['nama_barang']; ?>">
                                                <?php echo $row['nama_barang']; ?>
                                            </option>
                                        <?php
endwhile; ?>
                                    </select>
                                    <input type="number" class="item-row-input quantity-input" placeholder="Jumlah" min="1" onchange="calculateSubtotal(this)">
                                    <input type="number" class="item-row-input price-input" placeholder="Harga" min="0" step="100" onchange="calculateSubtotal(this)">
                                    <input type="number" class="item-row-input subtotal-input" placeholder="Subtotal" readonly>
                                    <button type="button" onclick="removeItem(this)" class="btn-remove-item">Hapus</button>
                                </div>
                            </div>
                            <button type="button" onclick="addItem()" class="btn-add-item">Tambah Item</button>
                        </div>

                        <div class="total-container">
                            <label class="form-group-stack" style="margin-bottom: 8px;"><span style="font-size: 13px; font-weight: 600; color: #4a5568;">Total Harga:</span></label>
                            <input type="text" id="totalDisplay" class="total-display-box" value="Rp 0" readonly>
                        </div>

                        <button type="submit" class="btn-save-pembelian">Simpan Pembelian</button>
                    </form>
                </div>

                <!-- Data Pembelian Table -->
                <div class="table-container">
                    <div class="table-header">
                        <h3 class="table-title">Daftar Pembelian</h3>
                    </div>
                    <div style="overflow-x: auto;">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>No. Faktur</th>
                                    <th>vendor</th>
                                    <th>Total Harga</th>
                                    <th>Tanggal</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while ($row = $stmt->fetch(PDO::FETCH_ASSOC)): ?>
                                <tr>
                                    <td style="font-weight: 700; color: #1a202c;"><?php echo $row['no_faktur']; ?></td>
                                    <td><?php echo $row['nama_vendor']; ?></td>
                                    <td><?php echo formatCurrency($row['total_harga']); ?></td>
                                    <td><?php echo date('d/m/Y', strtotime($row['tanggal_pembelian'])); ?></td>
                                    <td>
                                        <span class="badge <?php echo $row['status'] === 'completed' ? 'badge-success' : 'badge-warning'; ?>">
                                            <?php echo ucfirst($row['status']); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <div style="display: flex; gap: 8px;">
                                            <?php if ($row['status'] === 'pending'): ?>
                                                <form method="POST" style="display: inline;">
                                                    <input type="hidden" name="action" value="complete">
                                                    <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                                                    <button type="submit" class="btn btn-success btn-sm" 
                                                            onclick="return confirm('Konfirmasi penerimaan barang?')">
                                                        Terima
                                                    </button>
                                                </form>
                                            <?php
    endif; ?>
                                            <button onclick="viewDetail(<?php echo $row['id']; ?>)" 
                                                    class="btn btn-info btn-sm">Detail</button>
                                        </div>
                                    </td>
                                </tr>
                                <?php
endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <script>
        function addItem() {
            const container = document.getElementById('itemsContainer');
            const newItem = document.createElement('div');
            newItem.className = 'item-row-grid';
            
            newItem.innerHTML = `
                <select class="item-row-select barang-select" onchange="loadbarangInfo(this)">
                    <option value="">Pilih barang</option>
                    ${document.querySelector('.barang-select').innerHTML}
                </select>
                <input type="number" class="item-row-input quantity-input" placeholder="Jumlah" min="1" onchange="calculateSubtotal(this)">
                <input type="number" class="item-row-input price-input" placeholder="Harga" min="0" step="100" onchange="calculateSubtotal(this)">
                <input type="number" class="item-row-input subtotal-input" placeholder="Subtotal" readonly>
                <button type="button" onclick="removeItem(this)" class="btn-remove-item">Hapus</button>
            `;
            
            container.appendChild(newItem);
        }

        function removeItem(button) {
            if (document.querySelectorAll('.item-row-grid').length > 1) {
                button.parentElement.remove();
                calculateTotal();
            } else {
                alert('Minimal harus ada 1 item');
            }
        }

        function loadbarangInfo(select) {
            const option = select.options[select.selectedIndex];
            if (option.value) {
                const row = select.parentElement;
                const priceInput = row.querySelector('.price-input');
                priceInput.value = option.dataset.harga;
                calculateSubtotal(select);
            }
        }

        function calculateSubtotal(element) {
            const row = element.parentElement;
            const quantity = parseFloat(row.querySelector('.quantity-input').value) || 0;
            const price = parseFloat(row.querySelector('.price-input').value) || 0;
            const subtotal = quantity * price;
            
            row.querySelector('.subtotal-input').value = subtotal;
            calculateTotal();
        }

        function calculateTotal() {
            let total = 0;
            const items = [];
            
            document.querySelectorAll('.item-row-grid').forEach(row => {
                const select = row.querySelector('.barang-select');
                const quantity = parseFloat(row.querySelector('.quantity-input').value) || 0;
                const price = parseFloat(row.querySelector('.price-input').value) || 0;
                const subtotal = quantity * price;
                
                if (select.value && quantity > 0 && price > 0) {
                    total += subtotal;
                    items.push({
                        id: select.value,
                        quantity: quantity,
                        price: price,
                        subtotal: subtotal
                    });
                }
            });
            
            document.getElementById('totalDisplay').value = 'Rp ' + total.toLocaleString('id-ID');
            document.getElementById('totalHargaInput').value = total;
            document.getElementById('itemsInput').value = JSON.stringify(items);
        }

        function viewDetail(id) {
            alert('Detail pembelian ID: ' + id);
        }

        document.addEventListener('DOMContentLoaded', function() {
            calculateTotal();
        });
    </script>
</body>
</html>
