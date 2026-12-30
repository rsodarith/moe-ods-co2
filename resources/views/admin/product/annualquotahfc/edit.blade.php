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
        <h4 class="card-title">{{trans('label.item5')}}</h4>
    </div>
    <div class="assignquota card-body">
        <form action="{{route('annualquotahfc.update', @$aquotas[0]->id )}}" method="post">
          {{@csrf_field()}}
          {{ method_field('PUT')}}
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
        
           <div class="row">
			   <div class="col-md-12">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
			   </div> 
		   </div> 
         
            <div class="col-lg-12">
              @if(session()->has('status'))
                <div class="alert alert-danger">{{session()->get('status')}}</div>
              @endif

			  
                <div class="row">

                  <div class="col-md-6">                   
                    <div class="form-group bmd-form-group">
                         <label class="bmd-label-static">{{ trans('theadcol1.quota') }} *</label>
						 <input type="text" value="{{$aquotas[0]->substance}}" name="substance" class="form-control" disabled="disabled">
                        <input type="hidden" value="{{$aquotas[0]->gwp}}" name="gwp" id="gwpval">
                    </div>
                  </div>

                  <div class="col-md-6">
                    <div class="form-group bmd-form-group">
                        <label class="bmd-label-static">{{ trans('labeluse.assignquota') }}</label>
                           <input type="text" name="year" class="form-control" value="{{@$aquotas[0]->year }}" disabled="disabled">
                        
                    </div>
                  </div>


                </div>

              <div class="row">
                 

                   <div class="col-md-6">                   
                    <div class="form-group bmd-form-group">
                       <label style="font-size: 18px">
                        {{ trans('news.assign_gwpton') }}
                       </label>
                        <input type="number" step="0.000001" onkeyup="calAll('gwp')" id="gwp" name="gwp_kg" class="form-control" value="{{$aquotas[0]->gwp_ton}}">
                          {!! $errors->first('gwp_kg', '<p class="help-block" style="color: gray">' .trans('label1.assignquota') .' is required </p>') !!}
                        
                    </div>
                  </div>
                </div>
				
				
                <div class="row">
                  <div class="col-md-6">                   
                    <div class="form-group bmd-form-group">
                        <label class="bmd-label-static" id="odp_kg">{{ trans('news.assign_gwpkg') }}</label>
                        <input type="text" id="odp_co2eg" name="odp_co2eg" class="form-control" value="{{$aquotas[0]->gwp_ton*1000}}" readonly>
                    </div>
                  </div>

                   <div class="col-md-6">                   
                    <div class="form-group bmd-form-group">
                        <label class="bmd-label-static" id="quota_decided">{{ trans('news.assignquotaton') }} *</label> 
                        <input type="text" id="assign_qt" name="quota_decided" class="form-control" readonly value="{{$aquotas[0]->odp_mp}}">
                        {!! $errors->first('quota_decided', '<p class="help-block" style="color: gray">' .trans('sub.item7') .' is required </p>') !!}
                    </div>
                  </div>
                </div>
			  
			  
			  
			  
			  
			  
			  
			  
			  

              </div>
               <div class="col-lg-12">
              <div class="table pull-right">

                <button type="submit" id="save" class="btn btn-primary pull-right">{{trans('buttonsave.productimport')}}</button>
                <a href="{{ route('annualquotahfc.index') }}" class="btn btn-default pull-right">{{trans('buttoncancel.productimport')}}</a>
              </div>
            </div>
        
 
       


        </form>
      </div>
    </div>
  
  
  </div>
  </div>


@endsection

@section('script')
<script type="text/javascript">
  $(document).ready(function(){ 
     
  });
  
  function calculate(type){
   let gwp = $("#gwpval").val();
    let gwp_ton = $("#gwp").val();
    let odp_kg,assign_quota;
      odp_kg = parseFloat(gwp_ton) * 1000;
      if(parseFloat(gwp) > 0){
        assign_quota = parseFloat(gwp_ton) * 1000 / parseFloat(gwp);
      }
	  $("#assign_qt").val(assign_quota ? assign_quota.toFixed(2) : 0);
    $("#odp_co2eg").val(odp_kg ? odp_kg.toFixed(2) : 0);
  }

  function calcu(){
    let used= '{{ @$aquotas[0]->total_amount }}';
	let assign_quota = $("#assign_qt").val()*1000
   used = used - 0 
	usedDis = used/1000
   if(assign_quota < parseFloat(used)){
        $(".flash-message").html('<p class="alert alert-danger">Quota decided must be bigger or equal used amount (used amount is '+usedDis+' Ton)</p>');
        $("#save").css('display','none');
    }else{
        $(".flash-message").html('');
        $("#save").css('display','');
    }
  }
  
  function calAll(type){
	  calculate(type)
	  calcu()
  	
  }

</script>
@endsection