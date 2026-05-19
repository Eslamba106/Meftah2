@extends('frontend.layouts.app')

@section('content')
<style>
    .quote_wrap{
	background-image: url("https://meftah.techzone.so/resources/views/frontend/user/requestBg.png");
	background-size: 100% 100%;
	background-position: 50%;
    padding: 50px 0;
	background-repeat: no-repeat;
    }
    .right_info{
        text-align: center;
    }
    .right_info h3,.right_info p{
        color:#fff;
    }
    .quote_form {
	padding: 30px;
	box-shadow: 0 0 8px rgba(0,0,0,0.05);
	background: #fff;
	border-radius: 30px;
}
.inputBorder {
	border-radius: 5px;
	height: 50px;
}
.input-text {
	font-size: .875rem !important;
	line-height: 1.25rem !important;
}
.drag-area{
  border: 1px dashed #fff;
  height: 500px;
  width: 700px;
  border-radius: 5px;
  display: flex;
  align-items: center;
  justify-content: center;
  flex-direction: column;
}
.drag-area.active{
  border: 1px solid #fff;
}
.drag-area .icon{
  font-size: 100px;
  color: #fff;
}
.drag-area header{
  font-size: 30px;
  font-weight: 500;
  color: #fff;
}
.drag-area span{
  font-size: 25px;
  font-weight: 500;
  color: #fff;
  margin: 10px 0 15px 0;
}
.drag-area button{
  padding: 10px 25px;
  font-size: 20px;
  font-weight: 500;
  border: none;
  outline: none;
  background: #fff;
  color: #5256ad;
  border-radius: 5px;
  cursor: pointer;
}
.drag-area img{
  height: 100%;
  width: 100%;
  object-fit: cover;
  border-radius: 5px;
}

.drop_box {
  margin: 10px 0;
  padding: 30px;
  display: flex;
  align-items: center;
  justify-content: center;
  flex-direction: column;
  border:2px dotted #a3a3a3;
  border-radius: 5px;
  text-align: center;
}

.drop_box h4 {
  font-size: 16px;
  font-weight: 400;
  color: #2e2e2e;
}

.drop_box p {
  margin-top: 10px;
  margin-bottom: 20px;
  font-size: 12px;
  color: #a3a3a3;
}

.drop_box .btn {
  text-decoration: none;
  background-color: #46b457;
  color: #ffffff;
  padding: 10px 20px;
  border: none;
  outline: none;
  transition: 0.3s;
}

.drop_box .btn:hover{
  text-decoration: none;
  background-color: #ffffff;
  color: #46b457;
  padding: 10px 20px;
  border: none;
  outline: 1px solid #010101;
}
.drop_box .form input {
  margin: 10px 0;
  width: 100%;
  background-color: #e2e2e2;
  border: none;
  outline: none;
  padding: 12px 20px;
  border-radius: 4px;
}

.btnquote{
    background-color: #225463;
}
@media only screen and (min-width: 768px) and (max-width:1024px) {
    .quoteinfo {
	display:flex;
	text-align: center;
}
.quoteinfo.px-10{
    padding-left: 3rem;
    padding-right: 3rem;
}
}
@media (max-width: 767px) {
    .px-10{
        padding: 0;
    }
    .quoteinfo {
	display: block;
	text-align: center;
}
}
</style>
<link rel="stylesheet"
            href="https://meftah.techzone.so/public/assets/css/vendors.css">
        <link rel="stylesheet"
            href="https://meftah.techzone.so/public/assets/css/aiz-core.css?v=2639">
        <link rel="stylesheet"
            href="https://meftah.techzone.so/public/assets/css/custom-style.css">
            <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/flag-icon-css/7.2.3/css/flag-icons.css" integrity="sha512-pXqAnDt+dVx9fqGiB0sBeJGWcqNYytiVnGRwH3c1i83nSLjDAbbcrHJ0KJFrIE85ej/J5eVBGFZxHyZG3kB/5A==" crossorigin="anonymous" referrerpolicy="no-referrer" />
<section class="quote_wrap">
            <div class="container">
                <div class="row">
                    <div
                        class="px-10 px-14 flex flex-col sm:flex-row align-items-center gap-4 quoteinfo">
                        <div class="left_img mr-3">
                            <img alt="quoteIcon" loading="lazy" width="354"
                                height="354" decoding="async" data-nimg="1"
                                style="color: transparent; width: 130px; height: 130px;"
                                src="https://meftah.techzone.so/resources/views/frontend/user/myList.webp">
                        </div>

                        <div class="right_info">
                            <h3>Ordering in Bulk? Meftah's got your back with
                                special prices.</h3>
                            <p>Request a quote with details of your requirements
                                or upload your purchase order and we'll get back
                                to you with prices that suit you.</p>
                        </div>

                    </div>
                </div>

                <div class="row mt-4">
                <form action="{{ route('user.demorequest.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                    <div class="col-sm-12">
                        <div class="quote_form">
                            <div class="row">
                                <div class="col-sm-6 col-md-6">
                                    <div class="form-group">
                                        <label>Full Name * </label>
                                        <input type="text" class="form-control rounded-0" placeholder="{{ translate('Your Name') }}" name="name" value="" required>
                                    </div>
                                </div>

                                <div class="col-sm-6 col-md-6">
                                    <div class="form-group">
                                        <label>Email Address * </label>
                                        <input type="email" class="form-control rounded-0" placeholder="{{ translate('Your Email')}}" name="email" value="" / required>
                                    </div>
                                </div>

                                <div class="col-sm-6 col-md-12">
                                    <div class="row">
                                        <div class="col-sm-4">
                                            <label for>Phone Number * </label>
                                            <div class="input-group">
                                                <span class="input-group-text">
                                                    <div
                                                        class="flex flex-row w-full justify-center items-center">
                                                        <div
                                                            style="width: 23px; height: 16px;"
                                                            class="mb-1">
                                                            <img width="25px" height="20px"
                                                                src="{{ static_asset('images/flag.png') }}">
                                                        </div>
                                                        <div
                                                            class="text-black font-black text-sm ml-1">+252</div>
                                                    </div>
                                                </span>
                                                <input type="number" class="input-text border-md inputBorder shadow-none  form-control-lg form-control" placeholder="{{ translate('Your Phone')}}" aria-invalid="false" name="phone" value="" required>
                                                
                                            </div>
                                        </div>

                                    
                                        <div class="col-sm-4">
                                            <div class="form-group">
                                                <label>Company Name</label>
                                                <input type="text" name="company_name" class="form-control">
                                            </div>
                                        </div>
        
                                    </div>
                                </div>

                               
                                <div class="col-sm-12">
                                    <label for>Upload Documents</label>
                                    <div class="drop_box">

                                        <h4>Select File here</h4>

                                        <p>Files Supported: PDF, TEXT, DOC ,
                                            DOCX</p>
                                        
                                        <button class="btn" type="button">Choose File</button>
                                    </div>
                                    <input type="file" name="file" hidden
                                            accept=".doc,.docx,.pdf" id="fileID"
                                            style="display:none;">
                                </div>


                                <div class="col-sm-12">
                                    <div class="form-group">
                                        <label>Message</label>
                                        <textarea name="message" class="form-control" rows="3"></textarea>
                                      </div>
                                </div>

                                <div class="col-sm-12 text-center">
                                    <button type="submit" class="btn btn-primary btnquote">Request a Quote</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
                </div>
            </div>
        </section>


   



        
@section('script')

<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
            
            <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script>
        const dropArea = document.querySelector(".drop_box"),
  button = dropArea.querySelector("button"),
  dragText = dropArea.querySelector("header"),
  inputFile = document.getElementById("fileID");
let file;
var filename;

button.onclick = () => {
    inputFile.click();
};

inputFile.addEventListener("change", function (e) {
  var fileName = e.target.files[0].name;
  let filedata = `
   
    <div class="form">
    <h4>${fileName}</h4>
    <button class="btn" type="button">Choose File</button>
    </div>`
    ;
  dropArea.innerHTML = filedata;
});
$(document).ready(function(){

    var isoCountries = [
                { id: 'Afghanistan', text: 'Afghanistan'},
                { id: 'Aland', text: 'Aland Islands'},
                { id: 'Albania', text: 'Albania'},
                { id: 'Algeria', text: 'Algeria'},
                { id: 'American', text: 'American Samoa'},
                { id: 'Andorra', text: 'Andorra'},
                { id: 'Angola', text: 'Angola'},
                { id: 'Anguilla', text: 'Anguilla'},
                { id: 'Antarctica', text: 'Antarctica'},
                { id: 'Antigua', text: 'Antigua And Barbuda'},
                { id: 'Argentina', text: 'Argentina'},
                { id: 'Armenia', text: 'Armenia'},
                { id: 'Aruba', text: 'Aruba'},
                { id: 'Australia', text: 'Australia'},
                { id: 'Austria', text: 'Austria'},
                { id: 'Azerbaijan', text: 'Azerbaijan'},
                { id: 'Bahamas', text: 'Bahamas'},
                { id: 'Bahrain', text: 'Bahrain'},
                { id: 'Bangladesh', text: 'Bangladesh'},
                { id: 'Barbados', text: 'Barbados'},
                { id: 'Belarus', text: 'Belarus'},
                { id: 'Belgium', text: 'Belgium'},
                { id: 'Belize', text: 'Belize'},
                { id: 'Benin', text: 'Benin'},
                { id: 'Bermuda', text: 'Bermuda'},
                { id: 'Bhutan', text: 'Bhutan'},
                { id: 'Bolivia', text: 'Bolivia'},
                { id: 'Bosnia', text: 'Bosnia And Herzegovina'},
                { id: 'Botswana', text: 'Botswana'},
                { id: 'Bouvet', text: 'Bouvet Island'},
                { id: 'Brazil', text: 'Brazil'},
                { id: 'British', text: 'British Indian Ocean Territory'},
                { id: 'Brunei', text: 'Brunei Darussalam'},
                { id: 'Bulgaria', text: 'Bulgaria'},
                { id: 'Burkina', text: 'Burkina Faso'},
                { id: 'Burundi', text: 'Burundi'},
                { id: 'Cambodia', text: 'Cambodia'},
                { id: 'Cameroon', text: 'Cameroon'},
                { id: 'Canada', text: 'Canada'},
                { id: 'Cape', text: 'Cape Verde'},
                { id: 'Cayman', text: 'Cayman Islands'},
                { id: 'Central', text: 'Central African Republic'},
                { id: 'Chad', text: 'Chad'},
                { id: 'Chile', text: 'Chile'},
                { id: 'China', text: 'China'},
                { id: 'Christmas', text: 'Christmas Island'},
                { id: 'Cocos', text: 'Cocos (Keeling) Islands'},
                { id: 'Colombia', text: 'Colombia'},
                { id: 'Comoros', text: 'Comoros'},
                { id: 'Congo', text: 'Congo'},
                { id: 'Congo', text: 'Congo}, Democratic Republic'},
                { id: 'Cook', text: 'Cook Islands'},
                { id: 'Costa', text: 'Costa Rica'},
                { id: 'Cote', text: 'Cote D\'Ivoire'},
                { id: 'Croatia', text: 'Croatia'},
                { id: 'Cuba', text: 'Cuba'},
                { id: 'Cyprus', text: 'Cyprus'},
                { id: 'Czech', text: 'Czech Republic'},
                { id: 'Denmark', text: 'Denmark'},
                { id: 'Djibouti', text: 'Djibouti'},
                { id: 'Dominica', text: 'Dominica'},
                { id: 'Dominican', text: 'Dominican Republic'},
                { id: 'Ecuador', text: 'Ecuador'},
                { id: 'Egypt', text: 'Egypt'},
                { id: 'El', text: 'El Salvador'},
                { id: 'Equatorial', text: 'Equatorial Guinea'},
                { id: 'Eritrea', text: 'Eritrea'},
                { id: 'Estonia', text: 'Estonia'},
                { id: 'Ethiopia', text: 'Ethiopia'},
                { id: 'Falkland', text: 'Falkland Islands (Malvinas)'},
                { id: 'Faroe', text: 'Faroe Islands'},
                { id: 'Fiji', text: 'Fiji'},
                { id: 'Finland', text: 'Finland'},
                { id: 'France', text: 'France'},
                { id: 'French', text: 'French Guiana'},
                { id: 'French', text: 'French Polynesia'},
                { id: 'French', text: 'French Southern Territories'},
                { id: 'Gabon', text: 'Gabon'},
                { id: 'Gambia', text: 'Gambia'},
                { id: 'Georgia', text: 'Georgia'},
                { id: 'Germany', text: 'Germany'},
                { id: 'Ghana', text: 'Ghana'},
                { id: 'Gibraltar', text: 'Gibraltar'},
                { id: 'Greece', text: 'Greece'},
                { id: 'Greenland', text: 'Greenland'},
                { id: 'Grenada', text: 'Grenada'},
                { id: 'Guadeloupe', text: 'Guadeloupe'},
                { id: 'Guam', text: 'Guam'},
                { id: 'Guatemala', text: 'Guatemala'},
                { id: 'Guernsey', text: 'Guernsey'},
                { id: 'Guinea', text: 'Guinea'},
                { id: 'Guinea', text: 'Guinea-Bissau'},
                { id: 'Guyana', text: 'Guyana'},
                { id: 'Haiti', text: 'Haiti'},
                { id: 'Heard', text: 'Heard Island & Mcdonald Islands'},
                { id: 'Holy', text: 'Holy See (Vatican City State)'},
                { id: 'Honduras', text: 'Honduras'},
                { id: 'Hong', text: 'Hong Kong'},
                { id: 'Hungary', text: 'Hungary'},
                { id: 'Iceland', text: 'Iceland'},
                { id: 'India', text: 'India'},
                { id: 'Indonesia', text: 'Indonesia'},
                { id: 'Iran', text: 'Iran}, Islamic Republic Of'},
                { id: 'Iraq', text: 'Iraq'},
                { id: 'Ireland', text: 'Ireland'},
                { id: 'Isle', text: 'Isle Of Man'},
                { id: 'Italy', text: 'Italy'},
                { id: 'Jamaica', text: 'Jamaica'},
                { id: 'Japan', text: 'Japan'},
                { id: 'Jersey', text: 'Jersey'},
                { id: 'Jordan', text: 'Jordan'},
                { id: 'Kazakhstan', text: 'Kazakhstan'},
                { id: 'Kenya', text: 'Kenya'},
                { id: 'Kiribati', text: 'Kiribati'},
                { id: 'Korea', text: 'Korea'},
                { id: 'Kuwait', text: 'Kuwait'},
                { id: 'Kyrgyzstan', text: 'Kyrgyzstan'},
                { id: 'Lao', text: 'Lao People\'s Democratic Republic'},
                { id: 'Latvia', text: 'Latvia'},
                { id: 'Lebanon', text: 'Lebanon'},
                { id: 'Lesotho', text: 'Lesotho'},
                { id: 'Liberia', text: 'Liberia'},
                { id: 'Libyan', text: 'Libyan Arab Jamahiriya'},
                { id: 'Liechtenstein', text: 'Liechtenstein'},
                { id: 'Lithuania', text: 'Lithuania'},
                { id: 'Luxembourg', text: 'Luxembourg'},
                { id: 'Macao', text: 'Macao'},
                { id: 'Macedonia', text: 'Macedonia'},
                { id: 'Madagascar', text: 'Madagascar'},
                { id: 'Malawi', text: 'Malawi'},
                { id: 'Malaysia', text: 'Malaysia'},
                { id: 'Maldives', text: 'Maldives'},
                { id: 'Mali', text: 'Mali'},
                { id: 'Malta', text: 'Malta'},
                { id: 'Marshall', text: 'Marshall Islands'},
                { id: 'Martinique', text: 'Martinique'},
                { id: 'Mauritania', text: 'Mauritania'},
                { id: 'Mauritius', text: 'Mauritius'},
                { id: 'Mayotte', text: 'Mayotte'},
                { id: 'Mexico', text: 'Mexico'},
                { id: 'Micronesia', text: 'Micronesia}, Federated States Of'},
                { id: 'Moldova', text: 'Moldova'},
                { id: 'Monaco', text: 'Monaco'},
                { id: 'Mongolia', text: 'Mongolia'},
                { id: 'Montenegro', text: 'Montenegro'},
                { id: 'Montserrat', text: 'Montserrat'},
                { id: 'Morocco', text: 'Morocco'},
                { id: 'Mozambique', text: 'Mozambique'},
                { id: 'Myanmar', text: 'Myanmar'},
                { id: 'Namibia', text: 'Namibia'},
                { id: 'Nauru', text: 'Nauru'},
                { id: 'Nepal', text: 'Nepal'},
                { id: 'Netherlands', text: 'Netherlands'},
                { id: 'Netherlands', text: 'Netherlands Antilles'},
                { id: 'New', text: 'New Caledonia'},
                { id: 'New', text: 'New Zealand'},
                { id: 'Nicaragua', text: 'Nicaragua'},
                { id: 'Niger', text: 'Niger'},
                { id: 'Nigeria', text: 'Nigeria'},
                { id: 'Niue', text: 'Niue'},
                { id: 'Norfolk', text: 'Norfolk Island'},
                { id: 'Northern', text: 'Northern Mariana Islands'},
                { id: 'Norway', text: 'Norway'},
                { id: 'Oman', text: 'Oman'},
                { id: 'Pakistan', text: 'Pakistan'},
                { id: 'Palau', text: 'Palau'},
                { id: 'Palestinian', text: 'Palestinian Territory}, Occupied'},
                { id: 'Panama', text: 'Panama'},
                { id: 'Papua', text: 'Papua New Guinea'},
                { id: 'Paraguay', text: 'Paraguay'},
                { id: 'Peru', text: 'Peru'},
                { id: 'Philippines', text: 'Philippines'},
                { id: 'Pitcairn', text: 'Pitcairn'},
                { id: 'Poland', text: 'Poland'},
                { id: 'Portugal', text: 'Portugal'},
                { id: 'Puerto', text: 'Puerto Rico'},
                { id: 'Qatar', text: 'Qatar'},
                { id: 'Reunion', text: 'Reunion'},
                { id: 'Romania', text: 'Romania'},
                { id: 'Russian', text: 'Russian Federation'},
                { id: 'Rwanda', text: 'Rwanda'},
                { id: 'Saint', text: 'Saint Barthelemy'},
                { id: 'Saint', text: 'Saint Helena'},
                { id: 'Saint', text: 'Saint Kitts And Nevis'},
                { id: 'Saint', text: 'Saint Lucia'},
                { id: 'Saint', text: 'Saint Martin'},
                { id: 'Saint', text: 'Saint Pierre And Miquelon'},
                { id: 'Saint', text: 'Saint Vincent And Grenadines'},
                { id: 'Samoa', text: 'Samoa'},
                { id: 'San', text: 'San Marino'},
                { id: 'Sao', text: 'Sao Tome And Principe'},
                { id: 'Saudi', text: 'Saudi Arabia'},
                { id: 'Senegal', text: 'Senegal'},
                { id: 'Serbia', text: 'Serbia'},
                { id: 'Seychelles', text: 'Seychelles'},
                { id: 'Sierra', text: 'Sierra Leone'},
                { id: 'Singapore', text: 'Singapore'},
                { id: 'Slovakia', text: 'Slovakia'},
                { id: 'Slovenia', text: 'Slovenia'},
                { id: 'Solomon', text: 'Solomon Islands'},
                { id: 'Somalia', text: 'Somalia'},
                { id: 'South', text: 'South Africa'},
                { id: 'South', text: 'South Georgia And Sandwich Isl.'},
                { id: 'Spain', text: 'Spain'},
                { id: 'Sri', text: 'Sri Lanka'},
                { id: 'Sudan', text: 'Sudan'},
                { id: 'Suriname', text: 'Suriname'},
                { id: 'Svalbard', text: 'Svalbard And Jan Mayen'},
                { id: 'Swaziland', text: 'Swaziland'},
                { id: 'Sweden', text: 'Sweden'},
                { id: 'Switzerland', text: 'Switzerland'},
                { id: 'Syrian', text: 'Syrian Arab Republic'},
                { id: 'Taiwan', text: 'Taiwan'},
                { id: 'Tajikistan', text: 'Tajikistan'},
                { id: 'Tanzania', text: 'Tanzania'},
                { id: 'Thailand', text: 'Thailand'},
                { id: 'Timor', text: 'Timor-Leste'},
                { id: 'Togo', text: 'Togo'},
                { id: 'Tokelau', text: 'Tokelau'},
                { id: 'Tonga', text: 'Tonga'},
                { id: 'Trinidad', text: 'Trinidad And Tobago'},
                { id: 'Tunisia', text: 'Tunisia'},
                { id: 'Turkey', text: 'Turkey'},
                { id: 'Turkmenistan', text: 'Turkmenistan'},
                { id: 'Turks', text: 'Turks And Caicos Islands'},
                { id: 'Tuvalu', text: 'Tuvalu'},
                { id: 'Uganda', text: 'Uganda'},
                { id: 'Ukraine', text: 'Ukraine'},
                { id: 'United', text: 'United Arab Emirates'},
                { id: 'United', text: 'United Kingdom'},
                { id: 'United', text: 'United States'},
                { id: 'United', text: 'United States Outlying Islands'},
                { id: 'Uruguay', text: 'Uruguay'},
                { id: 'Uzbekistan', text: 'Uzbekistan'},
                { id: 'Vanuatu', text: 'Vanuatu'},
                { id: 'Venezuela', text: 'Venezuela'},
                { id: 'Viet', text: 'Viet Nam'},
                { id: 'Virgin', text: 'Virgin Islands}, British'},
                { id: 'Virgin', text: 'Virgin Islands}, U.S.'},
                { id: 'Wallis', text: 'Wallis And Futuna'},
                { id: 'Western', text: 'Western Sahara'},
                { id: 'Yemen', text: 'Yemen'},
                { id: 'Zambia', text: 'Zambia'},
                { id: 'Zimbabwe', text: 'Zimbabwe'}
            ];
            
            function formatCountry (country) {
              if (!country.id) { return country.text; }
              var $country = $(
                '<span class="flag-icon flag-icon-'+ country.id.toLowerCase() +' flag-icon-squared"></span>' +
                '<span class="flag-text">'+ country.text+"</span>"
              );
              return $country;
            };
            
            //Assuming you have a select element with name country
            // e.g. <select name="name"></select>
            
            $("[name='country']").select2({
                placeholder: "Select a country",
				templateResult: formatCountry,
                data: isoCountries
            });
            
            
        });
    </script>
  

@endsection
@endsection