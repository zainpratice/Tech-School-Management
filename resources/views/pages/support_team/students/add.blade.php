@extends('layouts.master')
@section('page_title', 'Admit Student')
@section('content')
        <div class="card">
            <div class="card-header bg-white header-elements-inline">
                <h6 class="card-title">Please fill The form Below To Admit A New Student</h6>

                {!! Qs::getPanelOptions() !!}
            </div>

            <form id="ajax-reg" method="post" enctype="multipart/form-data" class="wizard-form steps-validation" action="{{ route('students.store') }}" data-fouc>
               @csrf
                <h6>Personal data</h6>
                <fieldset>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Full Name: <span class="text-danger">*</span></label>
                                <input value="{{ old('name') }}" required type="text" name="name" placeholder="Full Name" class="form-control">
                                </div>
                            </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Address: <span class="text-danger">*</span></label>
                                <input value="{{ old('address') }}" class="form-control" placeholder="Address" name="address" type="text" required>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-3">
                            <div class="form-group">
                                <label>Email address: </label>
                                <input type="email" value="{{ old('email') }}" name="email" class="form-control" placeholder="Email Address">
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="gender">Gender: <span class="text-danger">*</span></label>
                                <select class="select form-control" id="gender" name="gender" required data-fouc data-placeholder="Choose..">
                                    <option value=""></option>
                                    <option {{ (old('gender') == 'Male') ? 'selected' : '' }} value="Male">Male</option>
                                    <option {{ (old('gender') == 'Female') ? 'selected' : '' }} value="Female">Female</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="form-group">
                                <label>Phone:</label>
                                <input value="{{ old('phone') }}" type="text" name="phone" class="form-control" placeholder="" >
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="form-group">
                                <label>Telephone:</label>
                                <input value="{{ old('phone2') }}" type="text" name="phone2" class="form-control" placeholder="" >
                            </div>
                        </div>

                    </div>

                    <div class="row">
                        <div class="col-md-3">
                            <div class="form-group">
                                <label>Date of Birth:</label>
                                <input name="dob" value="{{ old('dob') }}" type="text" class="form-control date-pick" placeholder="Select Date...">

                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="nal_id">Nationality: <span class="text-danger">*</span></label>
                                <select data-placeholder="Choose..." required name="nal_id" id="nal_id" class="select-search form-control" onchange="filterStatesByNationality(this.value)">
                                    <option value=""></option>
                                    @foreach($nationals as $nal)
                                        <option {{ (old('nal_id') == $nal->id ? 'selected' : '') }} value="{{ $nal->id }}">{{ $nal->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="state_id">State: <span class="text-danger">*</span></label>
                                <select required data-placeholder="Choose.." class="select-search form-control" name="state_id" id="state_id">
                                    <option value=""></option>
                                    @foreach($states as $st)
                                        <option {{ (old('state_id') == $st->id ? 'selected' : '') }} value="{{ $st->id }}">{{ $st->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="row">

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="bg_id">Blood Group: </label>
                                <select class="select form-control" id="bg_id" name="bg_id" data-fouc data-placeholder="Choose..">
                                    <option value=""></option>
                                    @foreach(App\Models\BloodGroup::all() as $bg)
                                        <option {{ (old('bg_id') == $bg->id ? 'selected' : '') }} value="{{ $bg->id }}">{{ $bg->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="d-block">Upload Passport Photo:</label>
                                <input value="{{ old('photo') }}" accept="image/*" type="file" name="photo" class="form-input-styled" data-fouc>
                                <span class="form-text text-muted">Accepted Images: jpeg, png. Max file size 2Mb</span>
                            </div>
                        </div>
                    </div>

                </fieldset>

                <h6>Student Data</h6>
                <fieldset>
                    <div class="row">
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="my_class_id">Class: <span class="text-danger">*</span></label>
                                <select onchange="getClassSections(this.value)" data-placeholder="Choose..." required name="my_class_id" id="my_class_id" class="select-search form-control">
                                    <option value=""></option>
                                    @foreach($my_classes as $c)
                                        <option {{ (old('my_class_id') == $c->id ? 'selected' : '') }} value="{{ $c->id }}">{{ $c->name }}</option>
                                        @endforeach
                                </select>
                        </div>
                            </div>

                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="section_id">Section: <span class="text-danger">*</span></label>
                                <select data-placeholder="Select Class First" required name="section_id" id="section_id" class="select-search form-control">
                                    <option {{ (old('section_id')) ? 'selected' : '' }} value="{{ old('section_id') }}">{{ (old('section_id')) ? 'Selected' : '' }}</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="my_parent_id">Parent: </label>
                                <select data-placeholder="Choose..."  name="my_parent_id" id="my_parent_id" class="select-search form-control">
                                    <option  value=""></option>
                                    @foreach($parents as $p)
                                        <option {{ (old('my_parent_id') == Qs::hash($p->id)) ? 'selected' : '' }} value="{{ Qs::hash($p->id) }}">{{ $p->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="year_admitted">Year Admitted: <span class="text-danger">*</span></label>
                                <select data-placeholder="Choose..." required name="year_admitted" id="year_admitted" class="select-search form-control">
                                    <option value=""></option>
                                    @for($y=date('Y', strtotime('- 10 years')); $y<=date('Y'); $y++)
                                        <option {{ (old('year_admitted') == $y) ? 'selected' : '' }} value="{{ $y }}">{{ $y }}</option>
                                    @endfor
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-3">
                            <label for="dorm_id">Dormitory: </label>
                            <select data-placeholder="Choose..."  name="dorm_id" id="dorm_id" class="select-search form-control">
                                <option value=""></option>
                                @foreach($dorms as $d)
                                    <option {{ (old('dorm_id') == $d->id) ? 'selected' : '' }} value="{{ $d->id }}">{{ $d->name }}</option>
                                    @endforeach
                            </select>

                        </div>

                        <div class="col-md-3">
                            <div class="form-group">
                                <label>Dormitory Room No:</label>
                                <input type="text" name="dorm_room_no" placeholder="Dormitory Room No" class="form-control" value="{{ old('dorm_room_no') }}">
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="form-group">
                                <label>Sport House:</label>
                                <input type="text" name="house" placeholder="Sport House" class="form-control" value="{{ old('house') }}">
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="form-group">
                                <label>Admission Number:</label>
                                <input type="text" name="adm_no" placeholder="Admission Number" class="form-control" value="{{ old('adm_no') }}">
                            </div>
                        </div>
                    </div>
                </fieldset>

                <h6>Payment Information</h6>
                <fieldset>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Admission Fee: <span class="text-danger">*</span></label>
                                <input value="{{ old('admission_fee', '5000') }}" required type="number" name="admission_fee" placeholder="Admission Fee" class="form-control" min="0">
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Tuition Fee (Annual): <span class="text-danger">*</span></label>
                                <input value="{{ old('tuition_fee', '20000') }}" required type="number" name="tuition_fee" placeholder="Annual Tuition Fee" class="form-control" min="0">
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Library Fee:</label>
                                <input value="{{ old('library_fee', '500') }}" type="number" name="library_fee" placeholder="Library Fee" class="form-control" min="0">
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Sports Fee:</label>
                                <input value="{{ old('sports_fee', '300') }}" type="number" name="sports_fee" placeholder="Sports Fee" class="form-control" min="0">
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Other Fees:</label>
                                <input value="{{ old('other_fee', '200') }}" type="number" name="other_fee" placeholder="Other Fees" class="form-control" min="0">
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Payment Method: <span class="text-danger">*</span></label>
                                <select class="select form-control" name="payment_method" required data-fouc data-placeholder="Choose Payment Method">
                                    <option value=""></option>
                                    <option {{ (old('payment_method') == 'cash') ? 'selected' : '' }} value="cash">Cash</option>
                                    <option {{ (old('payment_method') == 'bank_transfer') ? 'selected' : '' }} value="bank_transfer">Bank Transfer</option>
                                    <option {{ (old('payment_method') == 'cheque') ? 'selected' : '' }} value="cheque">Cheque</option>
                                    <option {{ (old('payment_method') == 'card') ? 'selected' : '' }} value="card">Card Payment</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Payment Status: <span class="text-danger">*</span></label>
                                <select class="select form-control" name="payment_status" required data-fouc data-placeholder="Choose Payment Status">
                                    <option value=""></option>
                                    <option {{ (old('payment_status') == 'paid') ? 'selected' : '' }} value="paid">Paid</option>
                                    <option {{ (old('payment_status') == 'partial') ? 'selected' : '' }} value="partial">Partial Payment</option>
                                    <option {{ (old('payment_status') == 'pending') ? 'selected' : '' }} value="pending">Pending</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Amount Paid:</label>
                                <input value="{{ old('amount_paid', '0') }}" type="number" name="amount_paid" placeholder="Amount Paid" class="form-control" min="0">
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Payment Reference/Transaction ID:</label>
                                <input value="{{ old('payment_reference') }}" type="text" name="payment_reference" placeholder="Payment Reference" class="form-control">
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label>Payment Notes:</label>
                                <textarea name="payment_notes" class="form-control" placeholder="Additional payment notes or comments" rows="3">{{ old('payment_notes') }}</textarea>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-12">
                            <div class="alert alert-info">
                                <h6><i class="icon-info22"></i> Payment Summary</h6>
                                <div id="payment-summary">
                                    <p><strong>Total Fees:</strong> <span id="total-fees">₦0</span></p>
                                    <p><strong>Amount Paid:</strong> <span id="amount-paid">₦0</span></p>
                                    <p><strong>Balance:</strong> <span id="balance">₦0</span></p>
                                </div>
                            </div>
                        </div>
                    </div>
                </fieldset>

            </form>
        </div>
    @endsection

    @section('scripts')
    <script>
        // Define state mappings for different nationalities
        const stateMappings = {
            // Pakistani states (Pakistani nationality has ID 136)
            136: [
                'Punjab', 'Sindh', 'Khyber Pakhtunkhwa', 'Balochistan', 
                'Islamabad Capital Territory', 'Azad Kashmir', 'Gilgit-Baltistan', 
                'Federally Administered Tribal Areas'
            ],
            // Add more nationality-state mappings as needed
            // 2: ['State1', 'State2'], // For other nationalities
        };

        // All available states from the server
        const allStates = @json($states->pluck('name', 'id'));

        function filterStatesByNationality(nationalityId) {
            const stateSelect = document.getElementById('state_id');
            const selectedNationalityId = parseInt(nationalityId);
            
            // Clear current options
            stateSelect.innerHTML = '<option value=""></option>';
            
            if (stateMappings[selectedNationalityId]) {
                // Filter states based on nationality
                const allowedStates = stateMappings[selectedNationalityId];
                
                // Find matching states from allStates
                Object.keys(allStates).forEach(stateId => {
                    const stateName = allStates[stateId];
                    if (allowedStates.includes(stateName)) {
                        const option = document.createElement('option');
                        option.value = stateId;
                        option.textContent = stateName;
                        stateSelect.appendChild(option);
                    }
                });
            } else {
                // If no specific mapping, show all states
                Object.keys(allStates).forEach(stateId => {
                    const option = document.createElement('option');
                    option.value = stateId;
                    option.textContent = allStates[stateId];
                    stateSelect.appendChild(option);
                });
            }
        }

        $(document).ready(function() {
            // Calculate payment summary
            function calculatePaymentSummary() {
                var admissionFee = parseFloat($('input[name="admission_fee"]').val()) || 0;
                var tuitionFee = parseFloat($('input[name="tuition_fee"]').val()) || 0;
                var libraryFee = parseFloat($('input[name="library_fee"]').val()) || 0;
                var sportsFee = parseFloat($('input[name="sports_fee"]').val()) || 0;
                var otherFee = parseFloat($('input[name="other_fee"]').val()) || 0;
                var amountPaid = parseFloat($('input[name="amount_paid"]').val()) || 0;
                
                var totalFees = admissionFee + tuitionFee + libraryFee + sportsFee + otherFee;
                var balance = totalFees - amountPaid;
                
                $('#total-fees').text('PKR ' + totalFees.toLocaleString());
                $('#amount-paid').text('PKR ' + amountPaid.toLocaleString());
                $('#balance').text('PKR ' + balance.toLocaleString());
                
                // Update balance color based on payment status
                if (balance <= 0) {
                    $('#balance').css('color', 'green');
                } else {
                    $('#balance').css('color', 'red');
                }
            }
            
            // Calculate on input change
            $('input[name="admission_fee"], input[name="tuition_fee"], input[name="library_fee"], input[name="sports_fee"], input[name="other_fee"], input[name="amount_paid"]').on('input', calculatePaymentSummary);
            
            // Initial calculation
            calculatePaymentSummary();
            
            // Update payment status based on amount paid
            $('input[name="amount_paid"]').on('input', function() {
                var admissionFee = parseFloat($('input[name="admission_fee"]').val()) || 0;
                var tuitionFee = parseFloat($('input[name="tuition_fee"]').val()) || 0;
                var libraryFee = parseFloat($('input[name="library_fee"]').val()) || 0;
                var sportsFee = parseFloat($('input[name="sports_fee"]').val()) || 0;
                var otherFee = parseFloat($('input[name="other_fee"]').val()) || 0;
                var amountPaid = parseFloat($(this).val()) || 0;
                
                var totalFees = admissionFee + tuitionFee + libraryFee + sportsFee + otherFee;
                
                if (amountPaid >= totalFees) {
                    $('select[name="payment_status"]').val('paid');
                } else if (amountPaid > 0) {
                    $('select[name="payment_status"]').val('partial');
                } else {
                    $('select[name="payment_status"]').val('pending');
                }
            });
        });
    </script>
    @endsection
