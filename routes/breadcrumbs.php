<?php


Breadcrumbs::for('dash', function ($trail) {
    $trail->push(trans('label.dashboard'), route('dashboard'));
});

/////////// license list//////////
Breadcrumbs::for('license_quota', function ($breadcrumbs) {
    $breadcrumbs->parent('dash');
    $breadcrumbs->push(trans('license.menu'),'#' );
    $breadcrumbs->push(trans('license.item1'), route('qlicense'));

});

Breadcrumbs::for('license_quota_detail', function ($breadcrumbs,$license) {
    $breadcrumbs->parent('dash');
    $breadcrumbs->push(trans('license.menu'),'#' );
    $breadcrumbs->push(trans('license.item1'), route('qlicense'));
    $breadcrumbs->push($license->no, route('qlicense.show',$license->id));

});

Breadcrumbs::for('license_material', function ($breadcrumbs) {
    $breadcrumbs->parent('dash');
    $breadcrumbs->push(trans('license.menu'),'#' );
    $breadcrumbs->push(trans('license.item2'), route('materiallicense'));

});

Breadcrumbs::for('request_materialdetail', function ($breadcrumbs, $request = null) {
    $id = $request?->id ?? request()->route('id') ?? request()->route('materialrequest') ?? '';
    $breadcrumbs->parent('dash');
    $breadcrumbs->push(trans('import.menu'), '#');
    $breadcrumbs->push(trans('import.item3'), route('materialrequest'));
    $breadcrumbs->push($id, route('materialrequest.materialrequest_detail', $id));
});

Breadcrumbs::for('license_equipment', function ($breadcrumbs) {
    $breadcrumbs->parent('dash');
    $breadcrumbs->push(trans('license.menu'),'#' );
    $breadcrumbs->push(trans('license.item3'), route('equipmentlicense'));

});

Breadcrumbs::for('license_equipmentdetail', function ($breadcrumbs,$request) {
    $breadcrumbs->parent('dash');
    $breadcrumbs->push(trans('license.menu'),'#' );
    $breadcrumbs->push(trans('license.item2'), route('equipmentlicense'));
     $breadcrumbs->push($request->request_no, route('equipmentlicense.show',$request->id));

});

///////////////////////////////////

// report substance ///
Breadcrumbs::for('report_substance', function ($breadcrumbs) {
    $breadcrumbs->parent('dash');
    $breadcrumbs->push(trans('report.menu'),'#' );
    $breadcrumbs->push(trans('report.item1'), route('report.isubstance'));

});

Breadcrumbs::for('report_company', function ($breadcrumbs) {
    $breadcrumbs->parent('dash');
    $breadcrumbs->push(trans('report.menu'),'#' );
    $breadcrumbs->push(trans('report.item2'), route('report.isubstanceByCompany'));

});

Breadcrumbs::for('report_port', function ($breadcrumbs) {
    $breadcrumbs->parent('dash');
    $breadcrumbs->push(trans('report.menu'),'#' );
    $breadcrumbs->push(trans('report.item3'), route('report.isubstanceByPort'));

});

Breadcrumbs::for('report_xcountry', function ($breadcrumbs) {
    $breadcrumbs->parent('dash');
    $breadcrumbs->push(trans('report.menu'),'#' );
    $breadcrumbs->push(trans('report.item4'), route('report.isubstanceByCountry'));

});

Breadcrumbs::for('report_mcountry', function ($breadcrumbs) {
    $breadcrumbs->parent('dash');
    $breadcrumbs->push(trans('report.menu'),'#' );
    $breadcrumbs->push(trans('report.item5'), route('report.isubstanceBymCountry'));

});

Breadcrumbs::for('report_purpose', function ($breadcrumbs) {
    $breadcrumbs->parent('dash');
    $breadcrumbs->push(trans('report.menu'),'#' );
    $breadcrumbs->push(trans('report.item6'), route('report.isubstanceByPurpose'));

});

////////////////////////////

// reporte equipment ///


Breadcrumbs::for('reporte_company', function ($breadcrumbs) {
    $breadcrumbs->parent('dash');
    $breadcrumbs->push(trans('report.menu1'),'#' );
    $breadcrumbs->push(trans('report.item2'), route('report.iequipmentByCompany'));

});

Breadcrumbs::for('reporte_port', function ($breadcrumbs) {
    $breadcrumbs->parent('dash');
    $breadcrumbs->push(trans('report.menu1'),'#' );
    $breadcrumbs->push(trans('report.item3'), route('report.iequipmentByPort'));

});

Breadcrumbs::for('reporte_xcountry', function ($breadcrumbs) {
    $breadcrumbs->parent('dash');
    $breadcrumbs->push(trans('report.menu1'),'#' );
    $breadcrumbs->push(trans('report.item4'), route('report.iequipmentByCountry'));

});

Breadcrumbs::for('reporte_mcountry', function ($breadcrumbs) {
    $breadcrumbs->parent('dash');
    $breadcrumbs->push(trans('report.menu1'),'#' );
    $breadcrumbs->push(trans('report.item5'), route('report.iequipmentBymCountry'));

});

Breadcrumbs::for('reporte_purpose', function ($breadcrumbs) {
    $breadcrumbs->parent('dash');
    $breadcrumbs->push(trans('report.menu1'),'#' );
    $breadcrumbs->push(trans('report.item6'), route('report.iequipmentByPurpose'));

});

////////////////////////////

// product imported
Breadcrumbs::for('product', function ($breadcrumbs) {
    $breadcrumbs->parent('dash');
    $breadcrumbs->push(trans('label.item1'),'#' );
    $breadcrumbs->push(trans('label.item2'), route('product.index'));

});
Breadcrumbs::for('view_article',function ($breadcrumbs){
   $breadcrumbs->parent('dash');
    $breadcrumbs->push(trans('article.art'),'#' );
    $breadcrumbs->push(trans('list_article.list'), route('article.get_datatable'));
});
Breadcrumbs::for('create_article',function ($breadcrumbs){
    $breadcrumbs->parent('dash');
    $breadcrumbs->push(trans('article.art'),'#' );
    $breadcrumbs->push(trans('view_article.create'), route('article.create'));
});
Breadcrumbs::for('edit_article',function ($breadcrumbs){
    $breadcrumbs->parent('dash');
    $breadcrumbs->push(trans('article.art'),'#' );
    $breadcrumbs->push(trans('list_article.list'), route('article.get_datatable'));
    $breadcrumbs->push(trans('e_art.edit_art'),'#' );
});


Breadcrumbs::for('edit', function ($breadcrumbs, $material) {
    $breadcrumbs->parent('dash');
    $breadcrumbs->push(trans('label.item1'),'#' );
    $breadcrumbs->push(trans('label.item2'), route('product.index'));
    $breadcrumbs->push(trans($material->substance), route('product.edit',$material));

});

Breadcrumbs::for('addp', function ($breadcrumbs) {
    $breadcrumbs->parent('dash');
    $breadcrumbs->push(trans('label.item1'),'#' );
    $breadcrumbs->push(trans('label.item2'), route('product.index'));
    $breadcrumbs->push(trans('tabbar.addnewSubstance'), route('product.create'));

});
// end product import


// product material
Breadcrumbs::for('producte', function ($breadcrumbs) {
    $breadcrumbs->parent('dash');
    $breadcrumbs->push(trans('label.item1'),'#' );
    $breadcrumbs->push(trans('label.item3'), route('productmaterial.index'));

});

Breadcrumbs::for('equipment', function ($breadcrumbs) {
    $breadcrumbs->parent('dash');
    $breadcrumbs->push(trans('label.item1'),'#' );
    $breadcrumbs->push(trans('label.item3'), route('productmaterial.index'));
     $breadcrumbs->push(trans('label.equipment'), route('productmaterial.create'));

});

Breadcrumbs::for('edite', function ($breadcrumbs,$material) {
    $breadcrumbs->parent('dash');
    $breadcrumbs->push(trans('label.item1'),'#' );
    $breadcrumbs->push(trans('label.item3'), route('productmaterial.index'));
    $breadcrumbs->push(trans($material->product_name), route('productmaterial.edit',$material));


});



// end product material

// price

Breadcrumbs::for('price', function ($breadcrumbs) {
    $breadcrumbs->parent('dash');
    $breadcrumbs->push(trans('label.item1'),'#' );
    $breadcrumbs->push(trans('label.item4'), route('price.index'));


});

Breadcrumbs::for('editprice', function ($breadcrumbs,$ifee) {
    $breadcrumbs->parent('dash');
    $breadcrumbs->push(trans('label.item1'),'#' );
    $breadcrumbs->push(trans('label.item4'), route('price.index'));
    $breadcrumbs->push("(".(int)($ifee->from)."-".(int)($ifee->to).")" , route('price.edit',$ifee));

});

Breadcrumbs::for('createprice', function ($breadcrumbs) {
    $breadcrumbs->parent('dash');
    $breadcrumbs->push(trans('label.item1'),'#' );
    $breadcrumbs->push(trans('label.item4'), route('price.index'));
    $breadcrumbs->push(trans('label.createpricekh'), route('price.create'));

});

// end price

// annual quota

Breadcrumbs::for('annualquotahfc', function ($breadcrumbs) {
    $breadcrumbs->parent('dash');
    $breadcrumbs->push(trans('label.item1'),'#' );
    $breadcrumbs->push(trans('news.annualquotahfc'), route('annualquotahfc.index'));

});
Breadcrumbs::for('showdetailhfc', function ($breadcrumbs,$quota) {
    $breadcrumbs->parent('dash');
    $breadcrumbs->push(trans('label.item1'),'#' );
$breadcrumbs->push(trans('news.annualquotahfc'), route('annualquotahfc.index'));
    $breadcrumbs->push($quota->substance, route('annualquota.show',$quota->id));

});

Breadcrumbs::for('whassign_hfc', function ($breadcrumbs) {
    $breadcrumbs->parent('dash');
    $breadcrumbs->push(trans('label.item1'),'#' );
    $breadcrumbs->push(trans('news.annualquotahfc'), route('annualquotahfc.index'));
    $breadcrumbs->push(trans('news.assign_quota_hfc'), route('annualquotahfc.create'));

});

Breadcrumbs::for('showdetail_hfc', function ($breadcrumbs,$quota) {
    $breadcrumbs->parent('dash');
    $breadcrumbs->push(trans('setquota.menu'),'#' );
    $breadcrumbs->push(trans('label.item11'), route('annualquotahfc.index'));
    $breadcrumbs->push($quota->substance, route('annualquotahfc.show',$quota->id));

});


Breadcrumbs::for('annualquota', function ($breadcrumbs) {
    $breadcrumbs->parent('dash');
    $breadcrumbs->push(trans('label.item1'),'#' );
    $breadcrumbs->push(trans('label.item5'), route('annualquota.index'));

});


Breadcrumbs::for('whassign', function ($breadcrumbs) {
    $breadcrumbs->parent('dash');
    $breadcrumbs->push(trans('label.item1'),'#' );
    $breadcrumbs->push(trans('label.item5'), route('annualquota.index'));
    $breadcrumbs->push(trans('label.assign_quota_breadcrum'), route('annualquota.create'));

});

Breadcrumbs::for('showdetail', function ($breadcrumbs,$quota) {
    $breadcrumbs->parent('dash');
    $breadcrumbs->push(trans('label.item1'),'#' );
    $breadcrumbs->push(trans('label.item5'), route('annualquota.index'));
    $breadcrumbs->push($quota->substance, route('annualquota.show',$quota->id));

});

Breadcrumbs::for('showdetaildouble', function ($breadcrumbs,$quota,$company) {
    $breadcrumbs->parent('dash');
    $breadcrumbs->push(trans('label.item1'),'#' );
    $breadcrumbs->push(trans('label.item5'), route('annualquota.index'));
    $breadcrumbs->push($quota->substance, route('annualquota.show',$quota->id));
    $breadcrumbs->push($company->company_name, '#');

});

Breadcrumbs::for('companyquota', function ($breadcrumbs) {
    $breadcrumbs->parent('dash');
    $breadcrumbs->push(trans('label.item1'),'#' );
    $breadcrumbs->push(trans('label.quotacompany'), route('annualquota.quotacompany'));

});
// end quota


///company 
Breadcrumbs::for('register', function ($breadcrumbs) {
    $breadcrumbs->parent('dash');
    $breadcrumbs->push(trans('label.item1'),'#' );
    $breadcrumbs->push(trans('label.item7'), route('register.index'));

});

Breadcrumbs::for('create', function ($breadcrumbs) {
    $breadcrumbs->parent('dash');
    $breadcrumbs->push(trans('label.item1'),'#' );
    $breadcrumbs->push(trans('label.item7'), route('register.index'));
    $breadcrumbs->push(trans('label.item8'), route('register.index'));
});

Breadcrumbs::for('registeredit', function ($breadcrumbs,$customer) {
    $breadcrumbs->parent('dash');
    $breadcrumbs->push(trans('label.item1'),'#' );
    $breadcrumbs->push(trans('label.item7'), route('register.index'));
    $breadcrumbs->push(trans('reg_update.navbar').': '.$customer->company_name , route('register.edit',$customer->id));
});

Breadcrumbs::for('registereditp', function ($breadcrumbs, $customer) {
    $breadcrumbs->parent('dash');
    $breadcrumbs->push(trans('label.item1'),'#' );
    $breadcrumbs->push(trans('label.item7'), route('register.index'));
    $breadcrumbs->push(trans('reg_update.navbarp').': '.$customer->company_name, route('register.editp',$customer->id));
});


Breadcrumbs::for('detail', function ($breadcrumbs, $customer) {
    $breadcrumbs->parent('dash');
    $breadcrumbs->push(trans('label.item1'),'#' );
    $breadcrumbs->push(trans('label.item7'), route('register.index'));
    $breadcrumbs->push(trans('navbar.register').': '.$customer->company_name, route('register.detail' , $customer->id));

});

//// end company 

Breadcrumbs::for('translate', function ($breadcrumbs) {
    $breadcrumbs->parent('dash');
    $breadcrumbs->push(trans('label.translate'),'#' );

});

Breadcrumbs::for('translateedit', function ($breadcrumbs) {
    $breadcrumbs->parent('dash');
    $breadcrumbs->push(trans('label.translate'),route('translate.index'));
    $breadcrumbs->push(trans('label.translateedit'),'#' );

});

Breadcrumbs::for('translatecreate', function ($breadcrumbs) {
    $breadcrumbs->parent('dash');
    $breadcrumbs->push(trans('label.translate'),route('translate.index'));
    $breadcrumbs->push(trans('label.createpricekh'),'#' );

});




/////////////// USer & Permission//////////////////////
Breadcrumbs::for('useradd', function ($breadcrumbs) {
    $breadcrumbs->parent('dash');
    $breadcrumbs->push(trans('permission.menu'),'#' );
    $breadcrumbs->push(trans('permission.item1'), route('user.index'));
    $breadcrumbs->push(trans('permission.item2'), route('signup'));

});

Breadcrumbs::for('user', function ($breadcrumbs) {
    $breadcrumbs->parent('dash');
    $breadcrumbs->push(trans('permission.menu'),'#' );
    $breadcrumbs->push(trans('permission.item1'), route('user.index'));

});

Breadcrumbs::for('userper', function ($breadcrumbs,$user) {
    $breadcrumbs->parent('dash');
    $breadcrumbs->push(trans('permission.menu'),'#' );
    $breadcrumbs->push(trans('permission.item1'), route('user.index'));
    $breadcrumbs->push(trans('permission.item2'), route('user.index'));

});
/////////////// USer & Permission//////////////////////

/// quota  request  ////////

Breadcrumbs::for('request_quota', function ($breadcrumbs) {
    $breadcrumbs->parent('dash');
    $breadcrumbs->push(trans('import.menu' ),'#');
    $breadcrumbs->push(trans('import.item2'), route('annualquotarequest'));
    

});

Breadcrumbs::for('request_quotadetail', function ($breadcrumbs,$quota) {
    $breadcrumbs->parent('dash');
    $breadcrumbs->push(trans('import.menu' ),'#');
    $breadcrumbs->push(trans('import.item2'), route('annualquotarequest'));
    $breadcrumbs->push($quota->id, route('annualquotarequest.showdetail',$quota->id));
    

});

Breadcrumbs::for('quota_assign', function ($breadcrumbs) {
    $breadcrumbs->parent('dash');
    $breadcrumbs->push(trans('import.menu'),'#' );
    $breadcrumbs->push(trans('import.item2'), route('annualquotarequest'));
    $breadcrumbs->push(trans('label.assign_quota_breadcrum'), route('annualquota.create'));

});

/////////////////////////////////////////////////////////////////////////////////////////


/// material request ///////////////////////////

Breadcrumbs::for('request_material', function ($breadcrumbs) {
    $breadcrumbs->parent('dash');
    $breadcrumbs->push(trans('import.menu' ),'#');
    $breadcrumbs->push(trans('import.item3'), route('materialrequest'));
    

});




/////////////////// equipmemnt request /////////////////


Breadcrumbs::for('equipmentrequest', function ($breadcrumbs) {
    $breadcrumbs->parent('dash');
    $breadcrumbs->push(trans('import.menu' ),'#');
    $breadcrumbs->push(trans('ad_equipment.title'),route('equipmentrequest'));

});

Breadcrumbs::for('equipmentrequestdetail', function ($breadcrumbs,$request) {
    $breadcrumbs->parent('dash');
    $breadcrumbs->push(trans('import.menu' ),'#');
    $breadcrumbs->push(trans('ad_equipment.title'),route('equipmentrequest'));
    $breadcrumbs->push($request->id, route('equipmentrequest.showdetail',$request->id));

});
/////////////////////////////////////////////////////////

/////////////// Countru

Breadcrumbs::for('list country',function($breadcrumbs)
{
    $breadcrumbs->parent('dash');
    $breadcrumbs->push(trans('back.country_isubstance'),'#');
    $breadcrumbs->push(trans('list.country1'),route('country.index'));

});
Breadcrumbs::for('edit country',function($breadcrumbs,$country)
{
    $breadcrumbs->parent('dash');
    $breadcrumbs->push(trans('back.country_isubstance'),'#');
    $breadcrumbs->push(trans('list.country1'),route('country.index'));
    $breadcrumbs->push(trans('edit.country4').':'.$country->countries_name,route('country.edit',$country->id));


});
Breadcrumbs::for('create country',function($breadcrumbs)
{
    $breadcrumbs->parent('dash');
    $breadcrumbs->push(trans('back.country_isubstance'),'#');
    $breadcrumbs->push(trans('create.country3'),route('country.create'));


});

/////// Port of Entry
Breadcrumbs::for('list entry',function($breadcrumbs)
{
    $breadcrumbs->parent('dash');
    $breadcrumbs->push(trans('back.placei_isubstance'),'#');
    $breadcrumbs->push(trans('liste.list_entry'),route('entry.index'));

});
Breadcrumbs::for('edit entry',function($breadcrumbs,$port)
{
    $breadcrumbs->parent('dash');
    $breadcrumbs->push(trans('back.placei_isubstance'),'#');
    $breadcrumbs->push(trans('liste.list_entry'),route('entry.index'));
    $breadcrumbs->push(trans('edite.edit_entry').':'.$port->port_name,route('entry.edit',$port->id));


});
Breadcrumbs::for('create entry',function($breadcrumbs)
{
    $breadcrumbs->parent('dash');
    $breadcrumbs->push(trans('back.placei_isubstance'),'#');
    $breadcrumbs->push(trans('createe.create_entry'),route('entry.create'));


});



Breadcrumbs::for('license_materialdetail', function ($breadcrumbs, $isubdetail) {
    $breadcrumbs->parent('dash');
    $breadcrumbs->push(trans('license.menu'), '#');
    $breadcrumbs->push(trans('license.item2'), route('materiallicense'));
    $breadcrumbs->push($isubdetail->request_no ?? $isubdetail->id, route('materiallicense.show', $isubdetail->id));
});
