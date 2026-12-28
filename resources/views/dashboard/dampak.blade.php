<div class="card border-success mb-3">
    <div class="card-body">
        <h5 class="text-success">Estimasi dampak lingkungan</h5>
        <div class="row">
            <div class="col-sm-6">
                <div class="fs-4 fw-bold text-success">{{ number_format($kg / 907 * 17, 2, ',', '.') }} pohon</div>
                <div>diperkirakan terselamatkan</div>
            </div>
            <div class="col-sm-6">
                <div class="fs-4 fw-bold text-success">{{ number_format($kg / 907 * 26500, 0, ',', '.') }} liter</div>
                <div>air diperkirakan dihemat</div>
            </div>
        </div>
        <small class="text-muted">Perkiraan berdasarkan angka US EPA: 17 pohon dan 7.000 galon air per ton kertas daur ulang.</small>
    </div>
</div>
