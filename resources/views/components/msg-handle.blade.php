 
 
  @if (session()->has('success'))
    <div class="alert alert-success alert-dismissible fade show text-center">
      <span class="alert-close" data-dismiss="alert"></span>
      <i class="fe-icon-check-square"></i>
      &nbsp;&nbsp;<strong>موفقیت آمیز</strong> {{ session()->get('success') }}
    </div>
  @endif
   
  @if ($errors->count())
        @foreach ($errors->all() as $error)
        <div class="alert alert-danger alert-dismissible fade show text-center">
          <span class="alert-close" data-dismiss="alert"></span>
          <i class="fe-icon-slash"></i>
          &nbsp;&nbsp;<strong>خطا: </strong>{{$error }}
        </div>
        @endforeach
  @endif      
  @if (session()->has('error'))  
        <div class="alert alert-danger alert-dismissible fade show text-center">
          <span class="alert-close" data-dismiss="alert"></span>
          <i class="fe-icon-slash"></i>
          &nbsp;&nbsp;<strong>خطا: </strong>{{ session()->get('error') }}
        </div> 
  @endif      