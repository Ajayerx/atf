@props(['dir'])
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ mighty_language_direction() }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ env('APP_NAME')}}</title>

    @include('partials.dashboard._head')
</head>
<body class="" >
@include('partials.dashboard._body')
</body>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.min.js" integrity="sha384-JZR6Spejh4U02d8jOt6vLEHfe/JQGiRRSQQxSfFWpi1MquVdAyjUar5+76PVCmYl" crossorigin="anonymous"></script>

<!-- Modal -->
<div class="modal fade" id="gstModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <form id="myForm" method="GET" action="">
        <div class="modal-header">
          <h5 class="modal-title" id="exampleModalLabel">GST Detail</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close" onclick="modal_close()">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
          <div class="form-group">
            <label for="gst">CGST(%)</label>
            <input type="text" class="form-control" id="cgst_validation" name="cgst" value="0" required>
          </div>
          <div class="form-group">
            <label for="gst">SGST(%)</label>
            <input type="text" class="form-control" id="sgst_validation" name="sgst" value="0" required>
          </div>
          <div class="form-group">
            <label for="gst">Company Name</label>
            <input type="text" placeholder="Company Name" class="form-control" id="company_name" name="company_name" value="">
          </div>
          <div class="form-group">
            <label for="gst">GST Number</label>
            <input type="text" placeholder="GST Number" class="form-control" id="gst_numbet" name="gst_number" value="">
          </div>
          <div class="form-group">
            <label for="gst">Details</label>
            <input type="text" placeholder="Details" class="form-control" id="details" name="details" value="">
          </div>
          <div class="form-group">
            <label for="gst">Address</label>
            <input type="text" placeholder="Address" class="form-control" id="address" name="address" value="">
          </div>
        </div>
        <div class="modal-footer">
          <a type="button" class="btn btn-secondary" data-dismiss="modal" onclick="modal_close()" style="color:white">Close</a>
          <button type="submit" class="btn btn-primary">Save changes</button>
        </div>
      </form>
    </div>
  </div>
</div>

<script type="text/javascript">
    
    function view_invoice(url)
    {
        $('#myForm').attr('action', url);
        $('#gstModal').modal('show');
    }

    function modal_close()
    {
        $('#gstModal').modal('hide');
    }

    $(document).ready(function(){
        $("#gst_validation").keypress(function(e){
            var keyCode = e.which;
            /*
              8 - (backspace)
              32 - (space)
              48-57 - (0-9)Numbers
            */
            if((keyCode != 8 || keyCode ==32 ) && (keyCode < 48 || keyCode > 57)) {
                return false;
            }
        });
    });
</script>
</html>
