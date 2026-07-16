
<x-app-layout>


<div class="container mt-5" style="direction: rtl; text-align: right;">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">احجز موعدك الآن</h4>
                </div>
                <div class="card-body">
                    
                    @if(session('success'))
                        <div class="alert alert-success">
                            {{ session('success') }}
                        </div>
                    @endif

                    @if($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('appointments.store') }}" method="POST">
                        @csrf

                        <!-- اختيار الدكتور -->
                        <div class="form-group mb-4">
                            <label for="doctor" class="form-label font-weight-bold">اختر الدكتور:</label>
                            <select name="doctor_id" id="doctor" class="form-control" required>
                                <option value="">-- اختر من الأطباء المتاحين --</option>
                                @foreach($doctors as $doctor)
                                    <option value="{{ $doctor->id }}">د. {{ $doctor->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- اختيار التاريخ والوقت -->
                        <div class="form-group mb-4">
                            <label for="date" class="form-label font-weight-bold">اختر التاريخ والوقت:</label>
                            <input type="datetime-local" name="appointment_date" id="date" class="form-control" required>
                        </div>

                        <div class="text-center">
                            <button type="submit" class="btn btn-success px-5">تأكيد الحجز</button>
                        </div>
                    </form>
                    
                </div>
            </div>
        </div>
    </div>
</div>
</x-app-layout>