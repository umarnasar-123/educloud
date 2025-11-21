@extends('layout.main')
@section('title','Edit Subject')

@section('main')

    <!-- ============================================================== -->
    <!-- Bread crumb and right sidebar toggle -->
    <!-- ============================================================== -->
    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h4 class="text-themecolor">Edit Subject</h4>
        </div>
        <div class="col-md-7 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item active">Edit Subject</li>
                </ol>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-lg-12 ">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title">Add Subject</h4>
                    {{--                    <h5 class="card-subtitle">made with bootstrap elements</h5>--}}
                    <form class="form pt-3" method="POST" action="{{route('subject-update-post',[$mod_id, $subject->id])}}">
                        @CSRF

                        @php
                            $sumQuestion = 0;
                        @endphp
                        @foreach($subjects as $key => $item)
                            @php
                                $sumQuestion +=  $item->ques_qty;
                            @endphp
                        @endforeach
                        @php
                            $totalQ =   $module->max_questions - $sumQuestion;

                            // ===================== SA work checking total question=================
                            $sumOfQuestionByModule = DB::table('qb_subjects')->where('module_id',$mod_id)->sum('QUES_QTY');
                            // dd($sumOfQuestionByModule,$totalQ);
                            $module= DB::table('qb_modules')->where('id', '=', $mod_id)->first()

                        @endphp

                        <div class="row align-items-center">
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Subject</label>
                                    <div class="input-group mb-3">
                                        <select class="form-control custom-select select2" name="course_id" required {{$module->max_questions == $sumQuestion ? 'disabled' : ''}}>
                                            <option value="">Select Subject</option>
                                            @foreach($course_offering as $item)
                                                <option value="{{$item->course_id}}" {{ $item->course_id == $subject->course_id ? 'selected' : ''}}>{{$item->course_title}}</option>
                                            @endforeach
                                            @if ($module->program_id==7)
                                            <option value="clo1">CLO-1</option>
                                            <option value="clo2">CLO-2</option>
                                            <option value="clo3">CLO-3</option>
                                            <option value="clo4">CLO-4</option>
                                            <option value="clo5">CLO-5</option>
                                            <option value="none-clo">NONE-CLO</option>
                                            @endif
                                        </select>
                                    </div>
                                </div>
                                @if( $errors->first('course_id') )
                                    <div class="text-danger">
                                        {{ $errors->first('course_id') }}
                                    </div>
                                @endif
                            </div>

                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Question Qty</label>
                                    <input type="number" name="ques_qty" required
                                           class="form-control" placeholder="Questions Quantity" {{$module->max_questions == $sumQuestion ? 'disabled' : ''}} id="ques_qty" onkeyup="checkQty(`{{$totalQ}}`,this.value)" value="{{$subject->ques_qty}}">
                                </div>
                                @if( $errors->first('ques_qty') )
                                    <div class="text-danger">
                                        {{ $errors->first('ques_qty') }}
                                    </div>
                                @endif
                            </div>
                            <div class="col-md-3">
                                <label for=""></label>
                                <button type="submit" class="btn btn-success mr-2" {{$module->max_questions == $sumQuestion ? 'disabled' : ''}}>Submit</button>
                            </div>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>

@endsection

@section('script')
<script>
    $(document).ready(function() {
    let ques_qty = document.getElementById('ques_qty');
    let ques_qty = document.getElementById('ques_qty');
    function checkQty(total, input) {
    function checkQty(total, input) {
        if(input > total) {
        if(input > total) {
            alert('Value Can not exceed total question allowed')
            alert('Value Can not exceed total question allowed')
            ques_qty.value = '';
            ques_qty.value = '';
        }
        }
    }
    }
    const totalQuestions = {{ $module->max_questions }};
    const sumOfQuestions = {{ $sumOfQuestionByModule }};
    const remainingQuestions = totalQuestions - sumOfQuestions;
    $('#ques_qty').on('input', function() {
        const inputVal = parseInt($(this).val(), 10);
        console.log(sumOfQuestions + inputVal, totalQuestions,'ssadsda');
        if (isNaN(inputVal) || inputVal < 0) {
            return; // Exit if the input is not a valid number or is negative
        }
        if (remainingQuestions < 0) {
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: `Total number of questions already exceeds the maximum allowed. Please remove ${Math.abs(remainingQuestions)} questions.`
            });
        }  else if (sumOfQuestions + inputVal > totalQuestions) {
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'Total number of questions exceeds the maximum allowed. Please remove some questions.'
            });
        }
    });
});
</script>
@endsection
