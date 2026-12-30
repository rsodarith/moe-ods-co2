@extends('layout.master')
@section('content')
<div class="row">
<div class="col-lg-12 col-md-12">
<div class="card">
<div class="card-header card-header-danger card-header-icon">
                  <div class="card-icon">
                    <i class="material-icons">description</i>
                  </div>
                  <h4 class="card-title">Custom Decleration LPCO:{{@$idata->licence_no}} </h4>
</div>
<div class="col-md-12">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</div>
 
    <div class="flash-message">
      <div class="flash-message">
        @foreach (['danger', 'warning', 'success', 'info'] as $key)
          @if(Session::has($key))
                    
            <p class="alert alert-{{ $key }}">{{ Session::get($key) }} </p>
          @endif
        @endforeach
      </div>
    </div>
 
<div class="card-body">
	
  <div class="row">
	  
	   <div class="col-md-12"> 
	   <div class="row">
		   <?php
		   $string = $idata->Custom->content;
		   $str = json_decode($string,true );
		   
		   ?>
	   
		     @foreach( $str[0] as $i =>  $value) 
		     	@if($i !== 'lPCOUtilizeItems' && $value !== NULL )
				 
  		  		 	   <div class="col-md-4"><strong class="theader">{{ $i }} :</strong></div>
  		  			   <div class="col-md-8"><label class="bmd-label-static">{{ $value }} </label></div>
				
				@endif
				@if($i == 'lPCOUtilizeItems' && $value !== NULL )
				<div class="col-md-12">
                    <table id="" class="table table-striped" style="width:100%">
	                    <thead class="text-warning">
	                      <tr>
                     
	                        <th width>item rank</th>
	                        <th >goods_description</th>
	                        <th >commercial_description</th>
	                        <th >number_of_package</th>
	                        <th >net_mass</th>
	                        <th >gross_mass</th>
	                        <th >number_of_package_oum</th>
	                      </tr>
	                    </thead>
                    <tbody>
 			   		 @foreach( $value as $j =>  $val) 
						  <tr>
							  <td>{{$val["item_rank"]}}</td>
							  <td>{{$val["goods_description"]}}</td>
							  <td>{{$val["commercial_description"]}}</td>
							  <td>{{$val["number_of_package"]}}</td>
							  <td>{{$val["net_mass"]}}</td>
							  <td>{{$val["gross_mass"]}}</td>
							  <td>{{$val["number_of_package_oum"]}}</td>
							  
						</tr>
						
					 @endforeach
				 	</tbody>
			 		</table>
				</div>
				@endif
		     @endforeach
		
		  
	   </div>
	  
	   
          
   </div>
 </div>

 
@endsection