<x-guest-layout>
   <section class="login-content">
      <div class="row m-0 align-items-center bg-white vh-100">
         <div class="col-md-6">
               <div class="mm-login-shapes-logo d-flex align-items-center justify-content-between">
               </div>
            <div class="row justify-content-center mb-4">
               <div class="col-md-10">
                  <div class="card card-transparent shadow-none d-flex justify-content-center mb-0 auth-card">
                     <div class="card-body">
                        <div class="auth-logo ">
                           <a href="{{route('dashboard')}}" class="navbar-brand d-flex align-items-center mb-5">
                              <img src="{{ getSingleMedia(appSettingData('get'),'site_logo',null) }}" class="img-fluid mode light-img rounded-normal light-logo site_logo_preview" alt="logo">                             
                              <img src="{{ getSingleMedia(appSettingData('get'),'site_dark_logo',null) }}" class="img-fluid mode dark-img rounded-normal darkmode-logo site_dark_logo_preview" alt="dark-logo">                              
                              {{-- <h3 class="logo-title mb-0 ml-2" style="margin-top: 6px;">Bulk Upload</h3> --}}
                           </a>
                        </div>
                        <h4 class="mb-4 text-right">Bulk Upload</h4>
                        <!-- <p class="text-center">Login to stay connected.</p> -->
                        <x-auth-session-status class="mb-4" :status="session('status')" />

                        <!-- Validation Errors -->
                        <x-auth-validation-errors class="mb-4" :errors="$errors" />
                        <form method="POST" action="{{ route('bulk-upload-api') }}" data-toggle="validator" enctype="multipart/form-data">
                            {{csrf_field()}}
                           <div class="row">
                              <div class="col-lg-12">
                                 <div class="form-group">
                                    <label for="file" class="form-label">Select file</label>
                                    <input id="file" type="file" name="csv_file" class="form-control" required>
                                 </div>
                              </div>
                           </div>
                           <div class="d-flex justify-content-center">
                              <button type="submit" class="btn btn-primary col-lg-12">Upload Now</button>
                           </div>
                        </form>
                     </div>
                  </div>
               </div>
            </div>
            <div class="sign-bg">
               
            </div>
         </div>
         <div class="col-md-6 d-md-block d-none bg-soft-warning p-0 mt-n1 vh-100 overflow-hidden">
            <img src="{{asset('images/auth/01.png')}}" class="img-fluid gradient-main animated-scaleX" alt="images">
         </div>
      </div>
   </section>
</x-guest-layout>
