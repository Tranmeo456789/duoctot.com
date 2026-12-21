@php
    use App\Helpers\Form as FormTemplate;
    use App\Helpers\MyFunction;
    use App\Helpers\Template as Template;

    $label            = config('myconfig.template.label');
    $formLabelAttr    = array_merge_recursive(
                            config('myconfig.template.form_element.label'),
                            ['class' => 'col-12']
                        );
    $formLabelAttr = MyFunction::array_fill_muti_values($formLabelAttr);

    $formInputAttr    = config('myconfig.template.form_element.input');
    $formEditorAttr = config('myconfig.template.form_element.editor');
    $formSelect2Attr  = config('myconfig.template.form_element.select2');
    $formSelect2GetChildAttr  = array_merge_recursive(
                                config('myconfig.template.form_element.select2'),
                                config('myconfig.template.form_element.get_child')
                            );
    $formSelect2GetChildAttr = MyFunction::array_fill_muti_values($formSelect2GetChildAttr);
    $star             = config('myconfig.template.star');
    $formInputWidth['widthInput']  =  'col-12';
    $inputHiddenID    = Form::hidden('user_id', $item['user_id']??null);
    $inputHiddenTask    = Form::hidden('task', 'update-item');
    $inputFileDel = isset($item['user_id']) ? Form::hidden('file-del') : '';
    $linkGetListDistrict = route('district.getListByParentID',['parentID' => 'value_new']);
    $linkGetListWard = route('ward.getListByParentID',['parentID' => 'value_new']);
    $itemsAddRule = config("myconfig.template.add_rule");
    $elements = [
        [
            'label'   => HTML::decode(Form::label('member_id', 'Mã affiliate', $formLabelAttr)),
            'element' => Form::text('codeRef', $item['codeRef']??null, array_merge($formInputAttr,['placeholder'=>'Mã affiliate(mã giới thiệu)','readonly' => 'readonly'])),
            'widthElement' => 'col-12 col-md-6'
        ],
        [
            'label'   => HTML::decode(Form::label('ref_register', 'Mã giới thiệu', $formLabelAttr)),
            'element' => Form::text('ref_register', $item['ref_register']??null, array_merge($formInputAttr,['placeholder'=>'Mã giới thiệu'])),
            'widthElement' => 'col-12 col-md-6'
        ],
        [
            'label'   => HTML::decode(Form::label('fullname', 'Họ tên' .  $star, $formLabelAttr)),
            'element' => Form::text('fullname', $item['fullname']??null, array_merge($formInputAttr,['placeholder'=>'Họ tên'])),
            'widthElement' => 'col-12'
        ],[
            'label'   => HTML::decode(Form::label('slug', 'Link Shop', $formLabelAttr)),
            'prefix' => url('/').'/',
            'element' => Form::text('slug', $item['slug']??null, array_merge($formInputAttr,['placeholder'=>'Nếu để trống tự động lấy theo slug họ và tên'])),
            'type'    => "url-page",
            'widthInput' => 'col-12'
        ],[
            'label'   => HTML::decode(Form::label('phone', $label['phone'], $formLabelAttr)),
            'element' => Form::text('phone', $item['phone']??null, array_merge($formInputAttr,['placeholder'=>$label['phone']])),
            'widthElement' => 'col-12 col-md-4'
        ],[
            'label'   => HTML::decode(Form::label('email', $label['email'], $formLabelAttr)),
            'element' => Form::text('email', $item['email']??null, array_merge($formInputAttr,['placeholder'=>$label['email']])),
            'widthElement' => 'col-12 col-md-4'
        ],[
            'label'   => HTML::decode(Form::label('password', 'Mật khẩu mới' .  $star, $formLabelAttr)),
            'element' => Form::password('password', array_merge($formInputAttr,['placeholder'=>'Nếu dùng mật khẩu cũ không nhập!','style'=>'border-right:0px'])),
            'type' => 'input-password',
            'widthElement' => 'col-12 col-md-4'
        ],[
            'label'   => HTML::decode(Form::label('details[province_id]', $label['province_id'] , $formLabelAttr)),
            'element' => Form::select('details[province_id]',$itemsProvince, $details['province_id']??($item['province_id']??null), array_merge($formSelect2GetChildAttr,['id' =>'details[province_id]','style' =>'width:100%','data-href'=>$linkGetListDistrict,'data-target' => '#district_id'])),
            'widthElement' => 'col-12 col-md-4'
        ],[
            'label'   => HTML::decode(Form::label('details[district_id]', $label['district_id'], $formLabelAttr)),
            'element' => Form::select('details[district_id]',[null=>"-- Chọn {$label['district_id']} --"] +  $itemsDistrict,  $details['district_id']??($item['district_id']??null), array_merge($formSelect2GetChildAttr,['id' =>'district_id','data-href'=>$linkGetListWard,'data-target' => '#ward_id','style' =>'width:100%'])),
            'widthElement' => 'col-12 col-md-4'
        ],[
            'label'   => HTML::decode(Form::label('details[ward_id]', $label['ward_id'], $formLabelAttr)),
            'element' => Form::select('details[ward_id]',[null=>"-- Chọn {$label['ward_id']} --"] +  $itemsWard,  $details['ward_id']??($item['ward_id']??null), array_merge($formSelect2Attr,['id' =>'ward_id','style' =>'width:100%'])),
            'widthElement' => 'col-12 col-md-4'
        ],[
            'label'   => HTML::decode(Form::label('address', $label['address'], $formLabelAttr)),
            'element' => Form::text('details[address]', $details['address']??null, array_merge($formInputAttr,['placeholder'=>$label['address']])),
            'widthElement' => 'col-12'
        ],[
            'label'   => HTML::decode(Form::label('sell_area', $label['sell_area'] , $formLabelAttr)),
            'element' => Form::select('details[sell_area]',[0 =>"-- Cả nước --"] + $itemsProvince, $details['sell_area']??0, array_merge($formSelect2Attr,['style' =>'width:100%','multiple' => 'multiple'])),
            'widthElement' => 'col-12'
        ],[
            'label'   => HTML::decode(Form::label('tax_code', $label['tax_code'], $formLabelAttr)),
            'element' => Form::text('details[tax_code]', $details['tax_code']??null, array_merge($formInputAttr,['placeholder'=>$label['tax_code']])),
            'widthElement' => 'col-12 col-md-6'
        ],
        [
            'label'   => HTML::decode(Form::label('person_represent', $label['person_represent'], $formLabelAttr)),
            'element' => Form::text('details[person_represent]', $details['person_represent']??null, array_merge($formInputAttr,['placeholder'=>$label['person_represent']])),
            'widthElement' => 'col-12 col-md-6'
        ],
        [
            'label'   => HTML::decode(Form::label('is_admin', 'Thêm quyền người dùng' , $formLabelAttr)),
            'element' => Form::select('is_admin',$itemsAddRule, $item['is_admin']??null, array_merge($formSelect2Attr,['style' =>'width:100%'])),
            'widthElement' => 'col-12 col-md-4'
        ],
        [
            'label'   => HTML::decode(Form::label('education_level', $label['education_level'], $formLabelAttr)),
            'element' => Form::text('education_level', $item['education_level']??null, array_merge($formInputAttr,['placeholder'=>$label['education_level']])),
            'widthElement' => 'col-12 col-md-8'
        ],
        [
            'label'   => HTML::decode(Form::label('image', 'Chọn ảnh đại diện', $formLabelAttr)),
            'element' => Template::showImageAndInputSingleFile('image', $item['image']?? ($item['details']['image']??null)),
            'widthInput' => 'col-11',
        ],
        [
            'label'   =>  HTML::decode(Form::label('meta_description', $label['meta_description'], $formLabelAttr)),
            'element' => Form::textarea('meta_description', $item['meta_description']?? null, array_merge($formInputAttr,['placeholder'=>$label['meta_description'],"rows"=>"5"]))
        ],
        [
            'label'   =>  HTML::decode(Form::label('experience', $label['experience'] .  $star, $formLabelAttr)),
            'element' => Form::textarea('experience', $item['experience']?? null, array_merge($formEditorAttr,['placeholder'=>$label['experience'],"rows"=>"5"]))
        ],
        [
                'label'   => Form::label('map', 'Bản đồ', $formLabelAttr),
                'element' => Form::textarea('details[map]', $item['details']['map']?? '', array_merge($formInputAttr,['placeholder'=>'Bản đồ',"rows"=>"5"]))
        ],
        [
            'label'   => HTML::decode(Form::label('show_phone', 'Trạng thái hiện SDT', $formLabelAttr)),
            'element' => Form::text('show_phone', $item['show_phone']??null, array_merge($formInputAttr,['placeholder'=>'Trạng thái hiện SDT'])),
            'widthElement' => 'col-12'
        ]
    ];
    $arrTypeUser = config('myconfig.template.type_user');
    foreach($arrTypeUser as $key_user => $type_user){
        $isChecked = isset($item['user_type_id']) ? ($item['user_type_id'] == $key_user) : ($key_user == 1);
        $elements[] = [
            'label'   => Form::label('name', $type_user, $formLabelAttr),
            'element' => Form::radio('user_type_id', $key_user,$isChecked,false ,array_merge($formInputAttr)),
            'type' =>'inline-text-right',
            'widthElement' => 'col-6 p-0',
            'styleFormGroup' => 'mb-2 h-35',
        ];
    }
    $elementThumb = [[
                'label'   => Form::label('albumImage', 'Album ảnh', ['class' => 'col-1 col-form-label']),
                'element' => Form::file('albumImage[]', array_merge($formInputAttr,['multiple'=>'multiple','accept'=>'image/*'])),
                'fileAttach'   => (!empty($item['user_id'])) ? Template::showImageAttachPreview($controllerName, $item['albumImage'],$item['albumImageHash'], $item['user_id'],['btn' => 'delete']) : null ,
                'type'    => "fileAttachPreview",
                'widthInput' => 'col-11',
            ]];
    $elementInputHidden = [[
        'element' => $inputHiddenID . $inputFileDel.$inputHiddenTask .Form::submit('Cập nhật', ['class'=>'btn btn-primary']),
        'type'    => "btn-submit-center"
        ]];
    $title = 'Cập nhật thông tin';
@endphp

{{ Form::open([
    'method'         => 'POST',
    'url'            => route("$controllerName.save"),
    'accept-charset' => 'UTF-8',
    'class'          => 'form-horizontal form-label-left',
    'enctype'        => 'multipart/form-data',
    'id'             => 'main-form' ])  }}
    <div class="row">
        {!! FormTemplate::show($elements,$formInputWidth)  !!}
        {!! FormTemplate::show($elementThumb,$formInputWidth)  !!}
        {!! FormTemplate::show( $elementInputHidden,$formInputWidth)  !!}
    </div>
{{ Form::close() }}
