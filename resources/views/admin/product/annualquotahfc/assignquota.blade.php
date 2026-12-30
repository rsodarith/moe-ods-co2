@extends('layout.master')

@section('content')
{{ Breadcrumbs::render('whassign_hfc') }}

<div class="row">
  <div class="col-lg-12 col-md-12">


  <div class="card">
    <div class="card-header card-header-danger card-header-icon">
        <div class="card-icon">
          <i class="material-icons">description</i>
        </div>
        <h4 class="card-title">{{ trans('news.annualquotahfc') }}</h4>
    </div>
    <form action="{{route('annualquotahfc.store')}}" method="post">
    <div class="assignquota card-body">
      @if( $message = session('success'))
    <div class="alert alert-success" role="alert">
      <a href="#" class="alert-link">{{$message}}</a>
    </div>
  @endif
  <div class="flash-message">
                  @foreach (['danger', 'warning', 'success', 'info'] as $key)
                    @if(Session::has($key))
                    
                         <p class="alert alert-{{ $key }}">{{ Session::get($key) }}
                         </p>
                         
                    @endif
                  @endforeach
         <p class="alert alert-danger alertm" style="display: none">{{ Session::get($key) }}</p>
   </div>
        
          {{@csrf_field()}}
        
             <div class="row"><div class="col-md-12">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</div> </div> 
            <div class="col-lg-12">
              @if(session()->has('status'))
                <div class="alert alert-danger">{{session()->get('status')}}</div>
              @endif



              <div class="row">
                <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
                  <button type="button" id="viewRequest_btn" class="btn btn-info btn-md pull-right" data-toggle="modal" data-target="#viewRequests">{{ trans('tab2.detail') }}</button>

                  <!-- Modal -->
                  <div id="viewRequest" class="modal fade" role="dialog">
                    <div class="modal-dialog modal-lg">

                      <!-- Modal content-->
                      <div class="modal-content">
                        <div class="modal-header">
                          <h4 class="modal-title">{{ trans('tab2.detail') }}</h4>
                        </div>
                        <div class="modal-body">
                          <table class="table" width="100%">
 
                            <thead>
                              <tr>
                                <th width="5%">#</th>
                                <th width="30%">{{ trans('theadcol2.register') }}</th>
                                <th width="40%">Substance</th>
                                <th width="25%">{{ trans('front.report_request') }}</th>
                              </tr>
                            </thead>
                            <tbody id="detailRequest">
                              
                            </tbody>
                          </table>
                        </div>
                        <div class="modal-footer">
                          <button type="button" class="btn btn-default" data-dismiss="modal">{{ trans('label_contact.close_btn') }}</button>
                        </div>
                      </div>

                    </div>
                  </div>

                </div>
              </div>  
            
                <div class="row">

                  <div class="col-md-6">                   
                    <div class="form-group bmd-form-group">
                         <label class="bmd-label-static">{{ trans('theadcol1.quota') }} *</label>
                          <select name="substance" class="form-control" id="isubstance" required>
                             <option value="" data-odp="" data-gwp=""></option>
                          @foreach($materils as $aq)
                              <option value="{{$aq->id}}" data-odp="{{ $aq->odp?$aq->odp: 0  }}" data-gwp="{{ $aq->gwp? $aq->gwp: 0 }}">{{$aq->substance}}</option>
                          @endforeach>  
                        </select>
                        
                    </div>
                  </div>

                  <div class="col-md-6">
                    <div class="form-group bmd-form-group">
                        <label class="bmd-label-static">{{ trans('labeluse.assignquota') }}</label>
                         <select name="year" class="form-control" id="year">
                      
                      </select>{!! $errors->first('year', '<p class="help-block" style="color: gray">'. trans('labeluse.assignquota') . ' is required</p>') !!}
                        
                    </div>
                  </div>


                </div>

              <div class="row">
 

                   <div class="col-md-6">                   
                    <div class="form-group bmd-form-group">
                        
                        <label  > {{ trans('news.assign_gwpton') }} </label>
                        <input type="number" step="0.000001" onkeyup="calculate('gwp')" id="gwp" name="gwp_kg" class="form-control" required>
                          {!! $errors->first('gwp_kg', '<p class="help-block" style="color: gray">' .trans('label1.assignquota') .' is required </p>') !!}
                        
                    </div>
                  </div>
                </div>
                <div class="row">
                  <div class="col-md-6">                   
                    <div class="form-group bmd-form-group">
                        <label class="bmd-label-static" id="odp_kg">{{ trans('news.assign_gwpkg') }}</label>
                        <input type="text" id="odp_co2eg" name="odp_co2eg" class="form-control" readonly>
                    </div>
                  </div>

                   <div class="col-md-6">                   
                    <div class="form-group bmd-form-group">
                        <label class="bmd-label-static" id="quota_decided">{{ trans('news.assignquotaton') }} </label> 
                        <input type="text" id="assign_qt" name="quota_decided" class="form-control" readonly>
                        {!! $errors->first('quota_decided', '<p class="help-block" style="color: gray">' .trans('sub.item7') .' is required </p>') !!}
                    </div>
                  </div>
                </div>

              

              </div>
              <div class="col-lg-12 pull-right">
                <button type="submit" class="btn btn-primary pull-right">{{ trans('label_contact.save_btn') }}</button>
                <a href="{{ route('annualquotahfc.index') }}" class="btn btn-danger pull-right" title="">{{ trans('label_contact.cancel_btn') }}</a>
           
              </div>

            </div>
       

            <!-- Modal -->
         
        </form>
      </div>
    </div>
  </div>

@endsection

@section('script')
<script type="text/javascript">

function addYear() {
   var currentYear = new Date().getFullYear();  
   
    for (var i = 0; i <6 ; i++ ) {
        
        $("#year").append(
            
            $("<option></option>")
                .attr("value", currentYear)
                .text(currentYear)
            
        );
        currentYear++;
    }
}
function calculate(type){
  // let odp = $("#isubstance").find(':selected').data('odp');
   let gwp = $("#isubstance").find(':selected').data('gwp');
//
//   let odp_ton = $("#odp").val();
  let gwp_ton = $("#gwp").val();
  let odp_kg,assign_quota;
  // if(type == 'odp'){
//     odp_kg = parseFloat(odp_ton) * 1000;
//     if(parseFloat(odp) > 0){
//       assign_quota = parseFloat(odp_ton) * 1000 / parseFloat(odp);
//     }
//   }else{
    odp_kg = parseFloat(gwp_ton) * 1000;
    if(parseFloat(gwp) > 0){
      assign_quota = parseFloat(gwp_ton) * 1000 / parseFloat(gwp);
    }
    
  // }
  $("#assign_qt").val(assign_quota ? assign_quota.toFixed(4) : 0);
  $("#odp_co2eg").val(odp_kg ? odp_kg.toFixed(4) : 0);
}


  $(document).ready(function(){

  addYear();  
  // $("input[name='gwp_kg']").prop('disabled',true);
    $("#isubstance").change(function(){
       $("#assign_qt").val('');
       $("#odp_co2eg").val('');
       $("#odp").val('');
       $("#gwp").val('');
    });

    // $("input[name='optradio']").change(function(){
//       let val = this.value;
//        $("#assign_qt").val('');
//        $("#odp_co2eg").val('');
//       if(val == 'odp'){
//         $("input[name='gwp_kg']").prop('disabled',true);
//         $("input[name='odp_kg']").prop('disabled',false);
//         $("#odp_kg").text("{{ trans('sub.item5') }}");
//         $("#gwp").val('');
//       }else{
//         $("input[name='gwp_kg']").prop('disabled',false);
//         $("input[name='odp_kg']").prop('disabled',true);
//         $("#odp_kg").text("{{ trans('sub.item6') }}");
//         $("#odp").val('');
//       }
//     });

      $("#viewRequest_btn").on('click',function(){
      // alert();
      var substance = $("#isubstance").val();
      var use_year = $("#year").val();
      if(substance != '' && use_year != ''){
        $.ajax({
          type: 'Post',
          url: '{{ route('annualquotahfc.detailrequest') }}',
          data: {
            //'id': substance,
            'use_year': use_year,
            "_token": "{{ csrf_token() }}"

          },
          success: function(res){
            var html = '',i=0,total=0;
            if(res == ''){
               html += '<tr>';
                html += '<td colspan="3"> No Request</td>';
              html += '</tr>';
            }else{
              

              $.each(res, function( key, value ) {
                  i++;
                   html +='<tr>'; 
                      html +='<td width="5%">'+i+'</td>'; 
                      html +='<td width="30%">'+value.company_name+'</td>'; 
                      html +='<td width="40%">'+value.com_name+'</td>'; 
                      html +='<td width="25%">'+value.request+'</td>'; 
                    html +='</tr>'; 
                    total += parseFloat(value.request);
              });

                html +='<tr>'; 
                  html +='<td></td>'; 
                   html +='<td></td>'; 
                  html +='<td >{{ trans('idata.isubstance_total') }} Kg</td>'; 

                  html +='<td >'+total+' Kg </td>'; 
                html +='</tr>'; 

            }

            $("#detailRequest").html(html);
          }
        });
        $('#viewRequest').modal('show');
      }else{
        $('#viewRequest').modal('hide');
        alert("Please select substance and Year to show!");
      }
      
    });

  });
</script>
@endsection
