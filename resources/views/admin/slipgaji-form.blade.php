@extends('master')
@section('top-navbar-left')
    <p class="font-13 font-dark-3 font-medium">
        Slip Gaji
    </p>
@endsection
@section('content')
    <div class="w-full rounded-xl border-0 p-10 bg-white">
        <p class="font-18 font-dark-3 font-semibold mb-10">Form Slip Gaji Karyawan</p>
        {{-- <form action="{{ url('ajukan-slipgaji') }}" method="post">
            @csrf
            <div class="grid xl:grid-cols-3 xl:gap-x-7">
                <div class="mb-6">
                    <label for="tanggal" class="font-13 font-medium font-dark-2 block mb-3">Tanggal <span
                            class="text-red-500">*</span></label>
                    <div class="relative">
                        <input type="text" id="tanggal" name="tanggal"
                            class="bg-white border border-gray-300 rounded-lg font-14 w-full get-date"
                            placeholder="24-05-2022" readonly required />
                        <i class="fa-solid fa-calendar-days absolute right-3 top-3 font-18 font-dark-2"></i>
                    </div>
                </div>
                <div class="mb-6">
                    <label for="nama" class="font-13 font-medium font-dark-2 block mb-3">Nama Karyawan <span
                            class="text-red-500">*</span></label>
                    <select id="nama" name="nama"
                        class="rounded-lg bg-white background-select border border-gray-300 font-12 font-medium font-dark-2 block w-full select-combo" required>
                        <option value="" selected disabled>Masukkan Nama</option>
                        @foreach ($users as $user)
                            <option value="{{ $user->id }}">{{ $user->nama }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-6">
                    <label for="gaji_pokok" class="font-13 font-medium font-dark-2 block mb-3">Gaji Pokok <span
                            class="text-red-500">*</span></label>
                    <div class="relative">
                        <input type="number" id="gaji_pokok" name="gaji_pokok"
                            class="bg-white border border-gray-300 rounded-lg font-14 w-full"
                            placeholder="Masukkan Gaji Pokok" required />
                    </div>
                </div>
                <div class="mb-6">
                    <label for="uang_lembur" class="font-13 font-medium font-dark-2 block mb-3">Uang Lembur <span
                            class="text-red-500">*</span></label>
                    <div class="relative">
                        <input type="number" id="uang_lembur" name="uang_lembur"
                            class="bg-white border border-gray-300 rounded-lg font-14 w-full"
                            placeholder="Masukkan Uang Lembur" required />
                    </div>
                </div>
                <div class="mb-6">
                    <label for="keterlambatan" class="font-13 font-medium font-dark-2 block mb-3">Denda Keterlambatan <span
                            class="text-red-500">*</span></label>
                    <div class="relative">
                        <input type="number" id="keterlambatan" name="keterlambatan"
                            class="bg-white border border-gray-300 rounded-lg font-14 w-full"
                            placeholder="Masukkan Denda Keterlambatan" required />
                    </div>
                </div>
                <div class="mb-6">
                    <label for="cicilan" class="font-13 font-medium font-dark-2 block mb-3">Cicilan Pinjaman <span
                            class="text-red-500">*</span></label>
                    <div class="relative">
                        <input type="number" id="cicilan" name="cicilan"
                            class="bg-white border border-gray-300 rounded-lg font-14 w-full"
                            placeholder="Masukkan Cicilan Pinjaman" required />
                    </div>
                </div>
                <div class="mb-6">
                    <label for="total_gaji" class="font-13 font-medium font-dark-2 block mb-3">Total Gaji <span
                            class="text-red-500">*</span></label>
                    <div class="relative">
                        <input type="number" id="total_gaji" name="total_gaji"
                            class="bg-white border border-gray-300 rounded-lg font-14 w-full"
                            placeholder="Masukkan Total Gaji" required />
                    </div>
                </div>
            </div>
            <div class="flex justify-end flex-wrap mt-10">
                <button type="button"
                    class="font-gray-3 background-purple-low-2 font-semibold font-14 rounded-lg py-3 px-5 mr-2">Kembali</button>
                <button type="submit"
                    class="text-white background-green font-semibold font-14 rounded-lg py-3 px-5">Ajukan</button>
            </div>
        </form> --}}
        <div class="overflow-x-auto relative rounded-lg mt-10">
            <table class="w-full" id="table">
                <thead class="uppercase font-gray font-14">
                    <tr>
                        <th scope="col">Nama</th>
                        <th scope="col">Gaji Pokok</th>
                        <th scope="col">Cicilan</th>
                        <th scope="col">Lembur</th>
                        <th scope="col">Biaya Lembur</th>
                        <th scope="col">Keterlambatan</th>
                        <th scope="col">Denda Keterlambatan</th>
                        <th scope="col">aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($dataUsers as $id => $item)
                        <tr>
                            <td>{{ $item['nama'] }} <br /> <span
                                    class="font-gray font-14 font-medium">{{ $item['jabatan'] }}</span></td>
                            <td>Rp {{ number_format($item['gaji_pokok'], 2, ',', '.') }}</td>
                            <td>Rp {{ number_format($item['total_cicilan'], 2, ',', '.') }}</td>
                            <td>{{ $item['total_lembur'] }} Menit ({{ $item['total_lembur'] / 60 }} Jam)</td>
                            <td><input type="number" id="lama_lembur{{ $id }}" name="lama_lembur"
                                    class="bg-white border border-gray-300 rounded-lg font-14 w-full" value="0"
                                    placeholder="Masukkan Biaya Lembur" /></td>
                            <td>{{ $item['keterlambatan'] }} Hari</td>
                            <td>
                                <input type="number" id="jumlah_denda{{ $id }}" name="jumlah_denda"
                                    class="bg-white border border-gray-300 rounded-lg font-14 w-full" value="0"
                                    placeholder="Masukkan Denda Keterlambatan" />
                            </td>
                            <td>
                                @if ($item['slip_gaji'] == 1 || $item['slip_gaji'] == 2 || $item['slip_gaji'] == -1)
                                    <button type="button"
                                        onclick="sendSlip('{{ $id }}', '{{ $item['gaji_pokok'] }}', '{{ $item['total_cicilan'] }}')"
                                        class="background-blue py-3 px-5 rounded-lg text-white font-13 font-semibold">Kirim
                                        Slip</button>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <form action="{{ url('ajukan-slipgaji') }}" method="post" class="hidden" id="formSalary">
        @csrf
        <input type="hidden" name="userID" id="userID" />
        <input type="hidden" name="salary" id="salary" />
        <input type="hidden" name="overtime" id="overtime" />
        <input type="hidden" name="late" id="late" />
        <input type="hidden" name="loan" id="loan" />
    </form>

    @push('scripts')
        <script>
            function sendSlip(id, salary, loan) {
                let lama_lembur = parseFloat($('#lama_lembur'+id).val());
                let jumlah_denda = parseFloat($('#jumlah_denda'+id).val());

                $('#userID').val(id);
                $('#salary').val(salary);
                $('#overtime').val(lama_lembur);
                $('#late').val(jumlah_denda);
                $('#loan').val(loan);

                $('#formSalary').submit();
            }
            $('#table').DataTable({
                fixedColumns: true,
                "aaSorting": [],
            });
            $('.select-combo').select2();
            $('.get-date').daterangepicker({
                locale: {
                    format: 'DD-MM-YYYY',
                },
                singleDatePicker: true,
                showDropdowns: true,

                maxYear: parseInt(moment().format('YYYY'), 10)
            });
        </script>
    @endpush
@endsection
