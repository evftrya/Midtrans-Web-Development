@extends('layouts.template')

@section('head')
    <script type="text/javascript" src="https://app.sandbox.midtrans.com/snap/snap.js"
        data-client-key="{{ env('MIDTRANS_CLIENT_KEY') }}"></script>
@endsection

@section('content')
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow-lg border-0 rounded-3">
                    <div class="card-header bg-primary text-white text-center">
                        <h4 class="mb-0">Informasi Pembayaran</h4>
                    </div>
                    <div class="card-body p-4">

                        <ul class="list-group list-group-flush">
                            <li class="list-group-item d-flex justify-content-between">
                                <span>Hari Berlangganan</span>
                                <strong>{{ $itemDetails[0]['quantity'] }} Hari</strong>
                            </li>
                            <li class="list-group-item d-flex justify-content-between">
                                <span>Nominal Pembayaran</span>
                                <strong>Rp
                                    {{ number_format($transactionDetails['gross_amount'], 0, ',', '.') }}</strong>
                            </li>
                            <li class="list-group-item d-flex justify-content-between">
                                <span>Nomor Transaksi</span>
                                <strong>{{ $transactionDetails['order_id'] }}</strong>
                            </li>
                            <li class="list-group-item d-flex justify-content-between">
                                <span>Nama</span>
                                <strong>{{ $customerDetails['first_name'] }}
                                    {{ $customerDetails['last_name'] }}</strong>
                            </li>
                            <li class="list-group-item d-flex justify-content-between">
                                <span>Email</span>
                                <strong>{{ $customerDetails['email'] }}</strong>
                            </li>
                            <li class="list-group-item d-flex justify-content-between">
                                <span>Nomor Telepon</span>
                                <strong>{{ $customerDetails['phone'] }}</strong>
                            </li>
                        </ul>

                        <div class="d-grid mt-4">
                            <button type="button" class="btn btn-success btn-lg" id="pay-button"
                                data-snap-token="{{ $snapToken }}" data-bs-toggle="modal" data-bs-target="#exampleModal">
                                <i class="bi bi-credit-card"></i> Bayar Sekarang
                            </button>
                        </div>

                        <!-- Modal -->
                        <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel"
                            aria-hidden="true">
                            <div class="modal-dialog w-auto">
                                <div class="modal-content border-0 bg-transparent w-auto h-auto">
                                    <div
                                        class="modal-body border-0 bg-transparent d-flex justify-content-center align-items-center">
                                        <div id="snap-container"></div>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('script')
    <script type="text/javascript">
        // For example trigger on button clicked, or any time you need
        var payButton = document.getElementById('pay-button');
        payButton.addEventListener('click', function() {
            window.snap.embed(this.getAttribute('data-snap-token'), {
                embedId: 'snap-container'
            });
        });
    </script>
@endsection
