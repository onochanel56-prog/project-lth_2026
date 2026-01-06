{{-- 1. ເອີ້ນໃຊ້ Layout ຫຼັກ --}}
@extends('layouts.app')

@section('title', 'ສາງສິນຄ້າ (Stock)')

@section('styles')
<style>
    /* ຕົບແຕ່ງ Header ແລະ ສ່ວນຄົ້ນຫາ */
    .header-section { 
        background: white; 
        padding: 25px; 
        border-radius: 15px; 
        box-shadow: 0 4px 12px rgba(0,0,0,0.05); 
        margin-bottom: 25px; 
    }
    
    /* ເນັ້ນສິນຄ້າທີ່ເຫຼືອໜ້ອຍ */
    .lowstock { 
        color: #dc3545; 
        font-weight: bold; 
        background-color: #fff5f5;
    }

    /* Highlight ຄຳທີ່ຄົ້ນຫາ */
    mark { 
        background-color: #ffeb3b; 
        padding: 0; 
        border-radius: 2px;
    }

    /* ສ່ວນສະແດງຜົນລວມ */
    .total-sum { 
        font-size: 1.3rem; 
        font-weight: bold; 
        color: var(--dark-green); 
        background: #e8f5e9; 
        padding: 15px; 
        border-radius: 12px; 
        border-left: 6px solid var(--medium-green); 
        display: inline-block;
        width: 100%;
    }

    /* ປັບແຕ່ງ Table ໃຫ້ເບິ່ງງ່າຍ */
    .table thead {
        background-color: var(--dark-green);
        color: white;
    }
    .table-hover tbody tr:hover {
        background-color: #f1f8f5;
    }
</style>
@endsection

@section('content')
<div class="container-fluid px-4">
    
    <div class="header-section text-center">
        <h2 class="fw-bold mb-4" style="color: var(--dark-green);">
            <i class="fas fa-warehouse me-2"></i> ຄົ້ນຫາສິນຄ້າໃນສາງ (Stock)
        </h2>
        
        <div class="row g-3 justify-content-center">
            <div class="col-md-4">
                <div class="input-group">
                    <span class="input-group-text bg-white"><i class="fas fa-search"></i></span>
                    <input type="text" id="descInput" class="form-control" placeholder="ພິມຄຳອະທິບາຍສິນຄ້າ...">
                </div>
            </div>
            <div class="col-md-2">
                <input list="listLocation" id="locationFilter" class="form-control" placeholder="-- ສາຂາ --">
                <datalist id="listLocation">
                    @foreach($locations as $loc) <option value="{{ $loc }}"> @endforeach
                </datalist>
            </div>
            <div class="col-md-2">
                <input list="listBrand" id="brandFilter" class="form-control" placeholder="-- ຍີ່ຫໍ້ --">
                <datalist id="listBrand">
                    @foreach($brands as $br) <option value="{{ $br }}"> @endforeach
                </datalist>
            </div>
            <div class="col-md-2">
                <input list="listType" id="typeFilter" class="form-control" placeholder="-- ປະເພດ --">
                <datalist id="listType">
                    @foreach($itemtypes as $t) <option value="{{ $t }}"> @endforeach
                </datalist>
            </div>
        </div>

        <div class="mt-4">
            <button id="refreshBtn" class="btn btn-outline-primary me-2"><i class="fas fa-sync-alt"></i> ລ້າງຄ່າໃໝ່</button>
            <button id="downloadBtn" class="btn btn-success me-2"><i class="fas fa-file-excel"></i> ສົ່ງອອກ Excel</button>
            <a href="/dashboard" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> ກັບໜ້າຫຼັກ</a>
        </div>
    </div>

    <div class="total-sum mb-4 text-center shadow-sm">
        <i class="fas fa-calculator me-2"></i> ຈຳນວນໃນຄັງທີ່ກັ່ນຕອງໄດ້: 
        <span id="currentTotal" class="text-danger fs-3 ms-2">0</span> ຊິ້ນ
    </div>

    <div class="table-responsive bg-white rounded-4 shadow-sm border">
        <table class="table table-hover align-middle mb-0" id="stockTable">
            <thead>
                <tr>
                    <th class="text-center py-3">ລະຫັດສາຂາ</th>
                    <th class="text-center py-3">Code ສິນຄ້າ</th>
                    <th class="text-center py-3">ຊະນິດສິນຄ້າ</th>
                    <th class="py-3">ຄຳອະທິບາຍ</th>
                    <th class="text-center py-3">ຈຳນວນໃນຄັງ</th>
                </tr>
            </thead>
            <tbody>
                @foreach($items as $row)
                <tr data-location="{{ $row['LocationID'] }}" 
                    data-brand="{{ $row['BrandID'] }}" 
                    data-type="{{ $row['ItemTypeID'] }}" 
                    data-stockqty="{{ $row['StockQty'] }}">
                    <td class="text-center">{{ $row['LocationID'] }}</td>
                    <td class="text-center fw-bold text-primary">{{ $row['ItemCode'] }}</td>
                    <td class="text-center"><span class="badge bg-light text-dark border">{{ $row['ItemTypeID'] }}</span></td>
                    <td>{{ $row['Description'] }}</td>
                    <td class="text-center fw-bold {{ $row['StockQty'] < 1 ? 'lowstock' : '' }}">
                        {{ number_format($row['StockQty']) }}
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection

@section('scripts')
<script>
    // ດຶງຂໍ້ມູນຈຳນວນລວມ
    const totalElement = document.getElementById('currentTotal');

    function applyFilters() {
        let loc = document.getElementById('locationFilter').value.toLowerCase().trim();
        let brand = document.getElementById('brandFilter').value.toLowerCase().trim();
        let type = document.getElementById('typeFilter').value.toLowerCase().trim();
        let keyword = document.getElementById('descInput').value.toLowerCase().trim();

        let rows = document.querySelectorAll('#stockTable tbody tr');
        let currentTotalSum = 0;

        rows.forEach(row => {
            let rowLocation = row.dataset.location.toLowerCase();
            let rowBrand = row.dataset.brand.toLowerCase();
            let rowType = row.dataset.type.toLowerCase();
            let rowStockQty = parseFloat(row.dataset.stockqty) || 0;
            
            let descCell = row.children[3];
            let descText = descCell.getAttribute('data-original') || descCell.textContent;

            // ເກັບຄ່າຕົ້ນສະບັບໄວ້ເພື່ອບໍ່ໃຫ້ Mark ຊ້ຳຊ້ອນ
            if(!descCell.getAttribute('data-original')) descCell.setAttribute('data-original', descText);

            // ກວດສອບເງື່ອນໄຂ Dropdown
            let passDropdown = (loc === '' || rowLocation.includes(loc)) && 
                               (brand === '' || rowBrand.includes(brand)) && 
                               (type === '' || rowType === type);
            
            // ກວດສອບເງື່ອນໄຂຄຳຄົ້ນຫາ
            let passDesc = keyword === '' || descText.toLowerCase().includes(keyword);

            if(passDropdown && passDesc){
                row.style.display = '';
                currentTotalSum += rowStockQty;
                
                // ເຮັດ Highlight ຄຳທີ່ຄົ້ນຫາ
                if(keyword !== ''){
                    let re = new RegExp('('+keyword+')','ig');
                    descCell.innerHTML = descText.replace(re, '<mark>$1</mark>');
                } else { 
                    descCell.innerHTML = descText; 
                }
            } else { 
                row.style.display = 'none'; 
            }
        });
        
        // ອັບເດດຕົວເລກລວມ
        totalElement.textContent = currentTotalSum.toLocaleString();
    }

    // ຈັບ Event ການພິມ
    ['descInput','locationFilter','brandFilter','typeFilter'].forEach(id => {
        document.getElementById(id).addEventListener('input', applyFilters);
    });

    // ປຸ່ມ Refresh
    document.getElementById('refreshBtn').addEventListener('click', () => {
        window.location.reload();
    });

    // ສັ່ງໃຫ້ Filter ເຮັດວຽກທັນທີທີ່ໂຫຼດໜ້າ
    document.addEventListener('DOMContentLoaded', applyFilters);
</script>
@endsection