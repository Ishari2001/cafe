<h2 class="page-title">Sales Dashboard</h2>

<style>
body{
    background:#f8fafc;
    font-family:system-ui,-apple-system,BlinkMacSystemFont;
}
.page-title{
    padding:20px;
    font-size:28px;
    font-weight:800;
    color:#111827;
}

/* ===== CARDS ===== */
.cards-grid{
    display:flex;
    flex-wrap:wrap;
    gap:24px;
    padding:0 20px 40px;
}
.card{
    flex:1 1 260px;
    background:#fff;
    border-radius:18px;
    padding:22px;
    box-shadow:0 12px 30px rgba(0,0,0,.08);
    transition:.2s;
}
.card:hover{ transform:translateY(-4px); }
.card h3{
    font-size:18px;
    font-weight:700;
    color:#1e3a8a;
    margin-bottom:12px;
}
.card .value{
    font-size:28px;
    font-weight:800;
    color:#111827;
    margin-bottom:6px;
}
.card .subtext{
    font-size:14px;
    color:#6b7280;
}
.clickable{ cursor:pointer; }

/* ===== LIST ===== */
.best-sellers{
    margin:0;
    padding-left:0;
    list-style:none;
    font-size:14px;
}
.best-sellers li{
    display:flex;
    align-items:center;
    gap:10px;
    margin-bottom:10px;
}
.best-sellers span{
    font-weight:700;
    color:#111827;
}

/* ===== MODAL ===== */
.modal{
    display:none;
    position:fixed;
    inset:0;
    background:rgba(0,0,0,.45);
    z-index:1000;
    align-items:center;
    justify-content:center;
}
.modal-content{
    background:#fff;
    width:90%;
    max-width:720px;
    border-radius:16px;
    box-shadow:0 20px 50px rgba(0,0,0,.2);
}
.modal-header{
    display:flex;
    justify-content:space-between;
    align-items:center;
    padding:18px 22px;
    border-bottom:1px solid #eee;
}
.modal-header h3{ margin:0; color:#1e3a8a; }
.close{
    font-size:26px;
    cursor:pointer;
    color:#6b7280;
}

/* ===== TABLE ===== */
.modal-table{
    width:100%;
    border-collapse:collapse;
}
.modal-table th,
.modal-table td{
    padding:12px 16px;
    border-bottom:1px solid #f1f5f9;
    font-size:14px;
}
.modal-table th{ background:#f8fafc; }
.total-row td{ font-weight:800; }
</style>

<div class="cards-grid">

    <!-- DAILY SALES (CLICKABLE) -->
    <div class="card clickable" onclick="openDailySalesModal()">
        <h3>Daily Sales</h3>
        <div class="value">LKR <?= number_format($dailySales ?? 0,2) ?></div>
        <div class="subtext">Click to view today’s orders</div>
    </div>

    <!-- WEEKLY -->
   <div class="card clickable" onclick="openWeeklySalesModal()">
    <h3>Weekly Revenue</h3>
    <div class="value">LKR <?= number_format($weeklyRevenue ?? 0,2) ?></div>
    <div class="subtext">Click to view this week’s orders</div>
</div>


    <!-- TOP SELLING (UNCHANGED) -->
 <div class="card clickable" onclick="openTopSellingModal()">
    <h3>Top-selling Items</h3>
    <ul class="best-sellers">
        <?php if(!empty($topSelling)): ?>
            <?php foreach($topSelling as $item): ?>
                <li>
                    <?php if(!empty($item['image'])): ?>
                        <img src="<?= base_url('uploads/'.$item['image']) ?>"
                             style="width:40px;height:40px;border-radius:8px;object-fit:cover">
                    <?php endif; ?>
                    <span><?= esc($item['item_name']) ?></span>
                    (<?= $item['total_sold'] ?> sold)
                </li>
            <?php endforeach; ?>
        <?php else: ?>
            <li>No items sold yet</li>
        <?php endif; ?>
    </ul>
</div>



    <!-- TOP CUSTOMERS (UNCHANGED) -->
    <div class="card clickable" onclick="openTopCustomersModal()">
    <h3>Top Customers</h3>
    <ul class="best-sellers">
        <?php if(!empty($topCustomers)): ?>
            <?php foreach($topCustomers as $c): ?>
                <li>
                    👤 <span><?= esc($c['name'] ?: $c['phone']) ?></span>
                    – Orders: <?= $c['total_orders'] ?>,
                    Spent: LKR <?= number_format($c['total_spent'],2) ?>
                </li>
            <?php endforeach; ?>
        <?php else: ?>
            <li>No customers found</li>
        <?php endif; ?>
    </ul>
</div>


</div>

<!-- ===== DAILY SALES MODAL ===== -->
<div id="dailySalesModal" class="modal">
    <div class="modal-content">

        <div class="modal-header">
            <h3>Today’s Sales Details</h3>
            <span class="close" onclick="closeDailySalesModal()">&times;</span>
        </div>

        <table class="modal-table">
            <thead>
                <tr>
                    <th>Product</th>
                    <th>Qty</th>
                    <th>Price</th>
                    <th>Total</th>
                </tr>
            </thead>
            <tbody id="dailySalesBody">
                <tr><td colspan="4">Loading...</td></tr>
            </tbody>
        </table>

    </div>
</div>


<!-- ===== WEEKLY SALES MODAL ===== -->
<div id="weeklySalesModal" class="modal">
    <div class="modal-content">

        <div class="modal-header">
            <h3>This Week’s Sales Details</h3>
            <span class="close" onclick="closeWeeklySalesModal()">&times;</span>
        </div>

        <table class="modal-table">
            <thead>
                <tr>
                    <th>Product</th>
                    <th>Qty</th>
                    <th>Price</th>
                    <th>Total</th>
                </tr>
            </thead>
            <tbody id="weeklySalesBody">
                <tr><td colspan="4">Loading...</td></tr>
            </tbody>
        </table>

    </div>
</div>

<div id="topSellingModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h3>Top-selling Items Details</h3>
            <span class="close" onclick="closeTopSellingModal()">&times;</span>
        </div>

        <table class="modal-table">
            <thead>
                <tr>
                    <th>Product</th>
                    <th>Qty Sold</th>
                    <th>Price</th>
                    <th>Total</th>
                </tr>
            </thead>
            <tbody id="topSellingBody">
                <tr><td colspan="4">Loading...</td></tr>
            </tbody>
        </table>
    </div>
</div>




<script>
function openTopSellingModal(){
    document.getElementById('topSellingModal').style.display = 'flex';

    fetch("<?= base_url('admin/reports/topSellingDetails') ?>")
        .then(r => r.json())
        .then(rows => {
            let html = '';
            let sum = 0;

            if(rows.length === 0){
                html = '<tr><td colspan="4">No sales yet</td></tr>';
            } else {
                rows.forEach(r => {
                    let total = r.total_sold * r.price;
                    sum += total;

                    html += `
                        <tr>
                            <td>${r.item_name}</td>
                            <td>${r.total_sold}</td>
                            <td>LKR ${Number(r.price).toFixed(2)}</td>
                            <td>LKR ${total.toFixed(2)}</td>
                        </tr>
                    `;
                });

                html += `
                    <tr class="total-row">
                        <td colspan="3" style="text-align:right">Grand Total</td>
                        <td>LKR ${sum.toFixed(2)}</td>
                    </tr>
                `;
            }

            document.getElementById('topSellingBody').innerHTML = html;
        });
}

function closeTopSellingModal(){
    document.getElementById('topSellingModal').style.display = 'none';
}

</script>



<script>
function openDailySalesModal(){
    document.getElementById('dailySalesModal').style.display = 'flex';

    fetch("<?= base_url('admin/reports/dailySalesDetails') ?>")
        .then(r => r.json())
        .then(rows => {
            let html = '';
            let sum = 0;

            if(rows.length === 0){
                html = '<tr><td colspan="4">No sales today</td></tr>';
            }else{
                rows.forEach(r => {
                    let total = r.quantity * r.price;
                    sum += total;

                    html += `
                        <tr>
                            <td>${r.item_name}</td>
                            <td>${r.quantity}</td>
                            <td>LKR ${Number(r.price).toFixed(2)}</td>
                            <td>LKR ${total.toFixed(2)}</td>
                        </tr>
                    `;
                });

                html += `
                    <tr class="total-row">
                        <td colspan="3" style="text-align:right">Grand Total</td>
                        <td>LKR ${sum.toFixed(2)}</td>
                    </tr>
                `;
            }

            document.getElementById('dailySalesBody').innerHTML = html;
        })
        .catch(err => {
            console.error('Fetch error:', err);
            document.getElementById('dailySalesBody').innerHTML = '<tr><td colspan="4">Error loading data</td></tr>';
        });
}


function closeDailySalesModal(){
    document.getElementById('dailySalesModal').style.display = 'none';
}
</script>


<script>
function openWeeklySalesModal(){
    document.getElementById('weeklySalesModal').style.display = 'flex';

    fetch("<?= base_url('admin/reports/weeklySalesDetails') ?>")
        .then(r => r.json())
        .then(rows => {
            let html = '';
            let sum = 0;

            if(rows.length === 0){
                html = '<tr><td colspan="4">No sales this week</td></tr>';
            }else{
                rows.forEach(r => {
                    let total = r.quantity * r.price;
                    sum += total;

                    html += `
                        <tr>
                            <td>${r.item_name}</td>
                            <td>${r.quantity}</td>
                            <td>LKR ${Number(r.price).toFixed(2)}</td>
                            <td>LKR ${total.toFixed(2)}</td>
                        </tr>
                    `;
                });

                html += `
                    <tr class="total-row">
                        <td colspan="3" style="text-align:right">Grand Total</td>
                        <td>LKR ${sum.toFixed(2)}</td>
                    </tr>
                `;
            }

            document.getElementById('weeklySalesBody').innerHTML = html;
        })
        .catch(err => {
            console.error('Fetch error:', err);
            document.getElementById('weeklySalesBody').innerHTML = '<tr><td colspan="4">Error loading data</td></tr>';
        });
}

function closeWeeklySalesModal(){
    document.getElementById('weeklySalesModal').style.display = 'none';
}

</script>

