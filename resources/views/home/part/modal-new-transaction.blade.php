<!-- Modal -->
    <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Isi Data Diri Terlebih Dahulu</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form action="transactions" method="post" id='form-new-transaction'>
                        @csrf
                        <input type="number" class="form-control d-none" id="days" name="days">

                        <div class="mb-3">
                            <label for="name" class="form-label">Nama Pertama</label>
                            <input type="text" class="form-control" id="name" name="first_name"
                                placeholder="Nama Pertama" required>
                        </div>

                        <div class="mb-3">
                            <label for="name" class="form-label">Nama terakhir</label>
                            <input type="text" class="form-control" id="name" name="last_name"
                                placeholder="Nama Terakhir" required>
                        </div>

                        <div class="mb-3">
                            <label for="email" class="form-label">Alamat Email</label>
                            <input type="email" class="form-control" id="email" name="email"
                                placeholder="contoh@email.com" required>
                        </div>

                        <div class="mb-3">
                            <label for="phone" class="form-label">Nomor Telepon</label>
                            <input type="text" class="form-control" id="phone" name="phone"
                                placeholder="08xxxxxxxxxx" required>
                        </div>
                    </form>

                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-primary" onclick="form_submit()">Save changes</button>
                </div>
            </div>
        </div>
    </div>