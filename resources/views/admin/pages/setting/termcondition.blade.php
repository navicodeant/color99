@extends('admin.layouts.default')
@section('title', 'Game Name')
@section('content')
<div class="main-panel">
    <div class="content-wrapper">
      
      <div class="row">
        <div class="col-md-12 grid-margin">
          <div class="d-flex justify-content-between flex-wrap">
            <div class="d-flex align-items-end flex-wrap">
              <div class="mr-md-3 mr-xl-5">
                <h2>UPI</h2>
                <div class="d-flex">
                    <i class="mdi mdi-home text-muted hover-cursor"></i>
                    <p class="text-muted mb-0 hover-cursor">&nbsp;/&nbsp;Setting</p>
                    <p class="text-muted mb-0 hover-cursor">&nbsp;/&nbsp;UPI</p>
                  </div>  
              </div>
              
            </div>
            <div class="d-flex justify-content-between align-items-end flex-wrap">
              
            </div>
          </div>
        </div>
      </div>
      
      <div class="row">
        <div class="col-md-12 grid-margin stretch-card">
          <div class="card">
            <div class="card-body dashboard-tabs p-3">
              @if(old('success'))
                <div class="alert alert-success">{{old('success')}}</div>
              @endif
              @if(old('error'))
                <div class="alert alert-danger">{{old('error')}}</div>
              @endif
              <form action="{{route('termcondition.store')}}" method="POST" enctype="multipart/form-data"> 
                @csrf
                <div class="form-group">
                  <label for="" >Term & condition</label>  
                  <textarea name="condition" id="tiny">{{ $data->description ?? '' }}</textarea>                     
                </div>

                <div class="row justify-content-center">
                  <div class="form-group col-md-6 ">
                    <button class="btn btn-primary btn-block">Save</button>
                  </div>
                </div>

              </form> 
            </div>
          </div>
        </div>
     
      </div>
    </div>
  </div>
@endsection

@section('script')  
  <script src="{{ url('js/tinymce/jquery.tinymce.min.js') }}"></script>
  <script src="{{ url('js/tinymce/tinymce.min.js') }}"></script>
  <script type="text/javascript">
     $('textarea#tiny').tinymce({
        height: 500,
        menubar: false,
        plugins: [
          'advlist autolink lists link image charmap print preview anchor',
          'searchreplace visualblocks code fullscreen',
          'insertdatetime media table paste code help wordcount'
        ],
        toolbar: 'undo redo | formatselect | bold italic backcolor | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | removeformat | help'
      });
  </script>
@endsection