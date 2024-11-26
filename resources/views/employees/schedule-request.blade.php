<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">Please verify schedule request</div>
                  <div class="card-body">
                   @if (session('resent'))
                        <div class="alert alert-success" role="alert">
                           {{ __('Schedule Request has been sent') }}
                       </div>
                   @endif
                   <a href="#">Take Action</a>
               </div>
           </div>
       </div>
   </div>
</div>
