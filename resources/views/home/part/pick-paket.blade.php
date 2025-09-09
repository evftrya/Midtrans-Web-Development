<!-- Call-to-Action terakhir -->
<div class="h-100vh d-flex flex-column justify-content-center align-items flex-column gap-2" id="footer">
    <div class="container px-5 d-flex flex-fill flex-column justify-content-center align-items-center flex-md-row gap-3 h-auto">
        <div class="d-flex w-100 h-auto justify-content-evenly align-items-center">
            @for($i=0;$i<3;$i++)
            <div class="container card w-auto p-3 h-auto d-flex flex-column justify-content-center align-items-center shadow-sm bg-info hover-bigger">
                <h5>Berlangganan Selama</h5>
                <h3 class="font-1 fs-1">{{$i+1}} Hari</h3>
                <h5 class="fw-bold price">Rp. {{($i+1)*15000}},-</h5>
                <hr>
                <button type="button" class="signup-button shadow d-flex justify-content-center align-items-center bg-black" data-bs-toggle="modal" data-bs-target="#exampleModal" onclick="set_days({{$i+1}})">
                    Daftar Sekarang
                </button>
            </div>
            @endfor
        </div>
    </div>
    <footer>
        <p class="clean-p"> Website ini dibuat sebagai bagian dari Case Assessment – Web Developer oleh Evi Fitriya</p>
    </footer>
</div>
