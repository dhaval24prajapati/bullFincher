<!DOCTYPE html>
<html lang="en">

@include('front.includes.head')
@include('front.includes.commonHeader')

<body>
    <!-- header start -->
    <!-- header end -->
    <!-- mid start -->
    <div class="mid">
        <div class="company">
            <div class="company-header">
                <div class="container">
                    <div class="company-header-col">
                        <div class="company-name">
                            <div class="brand-logo">
                                <img src="{{ $company->logo }}" alt="">
                                <input type="hidden" value="{{  $company->id }}" class="company_id">
                            </div> 
                            {{ $company->overviewDetails->companyName }}
                        </div>
                        @auth

                            @php
                                $followCompanies = auth()->user()->follow_company_ids;
                                $followComp = explode(',', $followCompanies);
                                
                                if(in_array($company->id, $followComp))
                                {
                                    $follow = '<a href="' .route('front.unfollow', $company->id).'" class="follow-btn">Unfollow</a>';
                                }
                                else{
                                    $follow = '<a href="'.route('front.follow', $company->id).'" class="follow-btn">Follow</a>';
                                }
                            echo $follow;
                        @endphp
                        @endauth
                        @guest
                            <a href="{{ route('front.follow', $company->id) }}" class="follow-btn">Follow</a>
                        @endguest
                    </div>
                </div>
            </div>
            <div class="container">
                <ul class="company-tab">
                   <li><a href="{{ route('front.companieOverviwe', $company->id) }}" class="overview">Overview</a></li>
                    <li><a href="{{ route('front.revenue', $company->id) }}" class="revenue">Revenue</a></li>
                    <li><a href="{{ route('front.financial', $company->id) }}" class="financials">Financials</a></li>
                    <li><a href="{{ route('front.employees', $company->id) }}" class="employees">Employees</a></li>
                    <li><a href="{{ route('front.competitors', $company->id) }}" class="competitors active">Competitors</a></li>
                </ul>
                <div class="overview">
                    <div class="title apple_competitors">{{ $company->overviewDetails->companyName }} competitors & Alternatives</div>
                    <div class="profit-year">
                        <div class="profitYear-col revenue-drop">
                            <label>Add Competitor:</label>
                            <div class="revenue-col">
                                <input type="hidden" name="company_symbol" id="company_symbol" value="{{ $company->symbol }}">
                                
                                
                                <select name="companies" multiple="multiple" id="companies" class="form-control companies custom-select">
                                    @foreach($allCompanies as $co)
                                        <option value="{{ $co['symbol'] }}">{{ $co['symbol'] }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div> 
                        
                        <div class="profitYear-col">
                            <label>Change Year:</label>
                            <select name="year" id="year" class="form-control custom-select year">
                                @php
                                    rsort($sortYears);
                                @endphp

                                <option value="">Select Year</option>
                                
                                @foreach($sortYears as $index => $year)

                                    @if($index == 0){
                                        <option value="{{ $year }}" selected>{{ $year }}</option>
                                    @else
                                        <option value="{{ $year }}">{{ $year }}</option>
                                    @endif
                                @endforeach
                            </select>
                        </div>
                        <div class="profitYear-col">
                            <label>Change Metric:</label>
                            <select name="first" id="first" class="form-control custom-select first">
                                <option value="">--Select--</option>
                                <option value="totalRevenue" selected>Revenue</option>
                                <option value="costOfRevenue">Cost of Revenue</option>
                                <option value="researchAndDevelopment">Research and Development</option>
                                <option value="sellingGeneralAndAdministrative">Selling, General and Administratative</option>
                                <option value="operatingExpenses">Total Operating Expense</option>
                                <option value="cashAndCashEquivalentsAtCarryingValue">Cash and Cash Equivalents </option>
                                <option value="inventory">Inventories</option>
                                <option value="totalCurrentAssets">Total Current Assets</option>
                                <option value="propertyPlantEquipment">Property, Plant and Equipment</option>
                                <option value="goodwill">Goodwill</option>
                                <option value="totalAssets">Total Assets</option>
                                <option value="totalLiabilities">Total Liabilities</option>
                                <option value="retainedEarnings">Retained Earnings</option>
                                <option value="totalShareholderEquity">Total Shareholder Equity</option>
                                <option value="commonStockSharesOutstanding">Common Stock Shares Outstanding</option>
                                <option value="depreciationDepletionAndAmortization">Depreciation & Amortization</option>
                                <option value="dividendPayout">Dividends Payout</option>
                                <option value="capitalExpenditures">Capital Expenditures (Capex)</option>
                                <option value="grossProfit">Gross Profit </option>
                                <option value="grossProfit_margin">Gross Profit Margin (%)</option>
                                <option value="operatingIncome">Operating Income</option>
                                <option value="operatingIncome_margin">Operating Income Margin (%) </option>
                                <option value="netIncome">Net Income</option>
                                <option value="netIncome_margin">Net Income Margin (%)</option>
                                <option value="ebit">EBIT</option>
                                <option value="ebit_margin">EBIT Margin (%)</option>
                                <option value="ebitda">EBITDA</option>
                                <option value="ebitda_margin">EBITDA Margin</option>
                                <option value="freeCashFlow">Free Cash Flow (FCF)</option>
                                <option value="freeCashFlow_margin">Free Cash Flow (FCF) Margin (%) </option>
                                <option value="returnOnEquity">Return on Equity (ROE)</option>
                                <option value="returnOnAssets">Return on Assets (ROA)</option>
                                <option value="revPerEmp">Revenue per Employee </option>
                                <option value="incomePerEmp">Net Income per Employee</option>
                                <option value="debtToEquity">Debt to Equity </option>
                                <option value="debtToAssets">Debt to Total Asset</option>
                                <option value="EVToRevenue">Enterprise value to Revenue </option>
                                <option value="EVToEBITDA">Enterprise value to EBITDA</option>
                                <option value="EnterpriseVal">Enterprise value</option>
                                <option value="cashDebt">Cash to Debt</option>
                                <option value="taxRate">Tax Rate (%) </option>
                                <option value="RetentionRation">Retention Ratio</option>
                                <option value="employees">Employees</option>

                            </select>
                        </div>
                        <div class="profitYear-col">
                            <label>Change Metric:</label>
                            <select name="second" id="second" class="form-control custom-select second">
                                <option value="">--Select--</option>
                                <option value="totalRevenue">Revenue</option>
                                <option value="costOfRevenue">Cost of Revenue</option>
                                <option value="researchAndDevelopment">Research and Development</option>
                                <option value="sellingGeneralAndAdministrative">Selling, General and Administratative</option>
                                <option value="operatingExpenses">Total Operating Expense</option>
                                <option value="cashAndCashEquivalentsAtCarryingValue">Cash and Cash Equivalents </option>
                                <option value="inventory">Inventories</option>
                                <option value="totalCurrentAssets">Total Current Assets</option>
                                <option value="propertyPlantEquipment">Property, Plant and Equipment</option>
                                <option value="goodwill">Goodwill</option>
                                <option value="totalAssets">Total Assets</option>
                                <option value="totalLiabilities">Total Liabilities</option>
                                <option value="retainedEarnings">Retained Earnings</option>
                                <option value="totalShareholderEquity">Total Shareholder Equity</option>
                                <option value="commonStockSharesOutstanding">Common Stock Shares Outstanding</option>
                                <option value="depreciationDepletionAndAmortization">Depreciation & Amortization</option>
                                <option value="dividendPayout">Dividends Payout</option>
                                <option value="capitalExpenditures">Capital Expenditures (Capex)</option>
                                <option value="grossProfit">Gross Profit </option>
                                <option value="grossProfit_margin">Gross Profit Margin (%)</option>
                                <option value="operatingIncome">Operating Income</option>
                                <option value="operatingIncome_margin">Operating Income Margin (%) </option>
                                <option value="netIncome" selected>Net Income</option>
                                <option value="netIncome_margin">Net Income Margin (%)</option>
                                <option value="ebit">EBIT</option>
                                <option value="ebit_margin">EBIT Margin (%)</option>
                                <option value="ebitda">EBITDA</option>
                                <option value="ebitda_margin">EBITDA Margin</option>
                                <option value="freeCashFlow">Free Cash Flow (FCF)</option>
                                <option value="freeCashFlow_margin">Free Cash Flow (FCF) Margin (%) </option>
                                <option value="returnOnEquity">Return on Equity (ROE)</option>
                                <option value="returnOnAssets">Return on Assets (ROA)</option>
                                <option value="revPerEmp">Revenue per Employee </option>
                                <option value="incomePerEmp">Net Income per Employee</option>
                                <option value="debtToEquity">Debt to Equity </option>
                                <option value="debtToAssets">Debt to Total Asset</option>
                                <option value="EVToRevenue">Enterprise value to Revenue </option>
                                <option value="EVToEBITDA">Enterprise value to EBITDA</option>
                                <option value="EnterpriseVal">Enterprise value</option>
                                <option value="cashDebt">Cash to Debt</option>
                                <option value="taxRate">Tax Rate (%) </option>
                                <option value="RetentionRation">Retention Ratio</option>
                                <option value="employees">Employees</option>
                           </select>
                        </div>
                    </div>
                    <section class="drp_chips_wrap mt-0 mb-3">
                        <!-- <li class="text-capitalize" >google <span>x</span></li> -->
                         <ul>
                            <li class="text-capitalize company-tag" id="clear-companies-btn-0" data-id="0" style="cursor: pointer; display: none;" >companies <span class="close_btn">X</span></li>
                            <li class="text-capitalize company-tag" id="clear-companies-btn-1" data-id="0" style="cursor: pointer; display: none;" >companies <span class="close_btn">X</span></li>
                            <li class="text-capitalize company-tag" id="clear-companies-btn-2" data-id="0" style="cursor: pointer; display: none;" >companies <span class="close_btn">X</span></li>
                            <li class="text-capitalize company-tag" id="clear-companies-btn-3" data-id="0" style="cursor: pointer; display: none;" >companies <span class="close_btn">X</span></li>
                            <li class="text-capitalize company-tag" id="clear-companies-btn-4" data-id="0" style="cursor: pointer; display: none;" >companies <span class="close_btn">X</span></li>
                           
                            <!-- <li class="text-capitalize" id="clear-companies-btn" style="cursor: pointer; display: none;" >companies <span class="close_btn">x</span></li> -->
                            <li class="text-capitalize" id="clear-year-btn" style="cursor: pointer; display: none;" >year <span class="close_btn">X</span></li>
                            <li class="text-capitalize" id="clear-first-btn" style="cursor: pointer; display: none;" >first <span class="close_btn">X</span></li>
                            <li class="text-capitalize" id="clear-second-btn" style="cursor: pointer; display: none;" >second <span class="close_btn">X</span></li>
                            <li class="text-capitalize" id="clear-all-btn" style="cursor: pointer; display: none;" >clear all<span class="close_btn">X</span></li>
                        </ul>
                    </section>
                    <div class="data-Poit default">
                        <div class="dataPoint-title com-title"><span>companies</span></div>
                        <div class="compe-company">
                            <div class="compeCompany-col co-main">
                                <div class="compeCompany-img" style="padding: 4px;"><img src="{{ asset('images/'.$company->logo) }}" alt=""></div>
                                <div class="compeCompany-title">{{ $company->overviewDetails->companyName }}</div>

                                <div class="compeCompany-text half-des">
                                    <p>{{ substr($company->overviewDetails->description, 0, 50) }}......</p>
                                </div>
                                <div class="compeCompany-text full-des">
                                    <p>{{ $company->overviewDetails->description }}</p>
                                </div>
                                @if(strlen($company->overviewDetails->description) > 50)
                                <div class="readMore-btn read"><a href="#!">View More</a></div>
                                 <div class="readMore-btn read-less"><a href="#!">View Less</a></div>
                                @endif
                            </div>
                        </div>
                    </div>                   
                    <div id="competitors-result">
                        
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- mid end -->
    <!-- footer start -->
    @include('front.includes.footer')
    <!-- footer end -->
    
    <script>
    function myFunction(x) {
        x.classList.toggle("change");
    }
    </script>
    <!-- toggle search start-->
    <script>
    $(".searchIcon-btn").click(function() {
        $(".search-form").toggleClass("active");
    });
    </script>
     <!-- toggle search end-->
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script type="text/javascript">
       
        function arrayRemoveVal(array, removeValue){
            var newArray = jQuery.grep(array, function(value) {return value != removeValue;});
            return newArray;
        }

        $(document ).ready(function() {
            var company_symbol = $('#company_symbol').val();
            var company_id = $('.company_id').val();
            var company_array1 = [];
            var company_array = [];
            var promoItems = [];
            var company_array_list = [];

            const allCompanies  = '<?php echo json_encode($allCompanies); ?>';
            const obj = JSON.parse(allCompanies);

            $.each(obj, function( key, value ) {
              company_array_list.push(value.symbol);
            });

            promoItems = arrayRemoveVal(company_array_list, company_symbol);
            
            company_array1.push(company_symbol);

            company_array =  $.merge(company_array1, promoItems );

            var company_array = company_array.slice(0,5);         
            
            $('.full-des').hide();
            $('.read-less').hide();
            $('.read').click(function(){
                $('.half-des').hide();
                $('.full-des').show();
                $(this).hide();
                $('.read-less').show();
            });

            $('.read-less').click(function(){
                $('.half-des').show();
                $('.full-des').hide();
                $(this).hide();
                $('.read').show();
            });

            $(".companies").select2({
              maximumSelectionLength: 5,
            });

            $('.companies').val(company_array).trigger("change");
            
            $( "#companies, #year, #first, #second" ).change(function() {
                getFilterData();
            });

            getFilterData();

            var companiesData = $('.companies').select2("data");
            if(companiesData != ''){
                $.each(companiesData, function( index, value ) {
                    $('#clear-companies-btn-'+index).show();
                    $('#clear-all-btn').show();
                    $('#clear-companies-btn-'+index).text(value.text +' x');
                    $('#clear-companies-btn-'+index).attr('data-id',index);
                });
            }
            
            if($('.year').val() != '')
            {
                $('#clear-year-btn').show();
                $('#clear-all-btn').show();
                $('#clear-year-btn').text($("#year option:selected").text()+ ' x');
            }

            if($('.first').val() != '')
            {
                $('#clear-first-btn').show();
                $('#clear-all-btn').show();
                $('#clear-first-btn').text($("#first option:selected").text()+ ' x');
            }

            if($('.second').val() != '')
            {
                $('#clear-second-btn').show();
                $('#clear-all-btn').show();
                $('#clear-second-btn').text($("#second option:selected").text()+ ' x');
            }
        });
       
        function getFilterData()
        {
            var companies = $('.companies').val();
            var company_id = $('.company_id').val();
            var year = $('#year').val();
            var first = $('#first').val();
            var second = $('#second').val();
            var first_text = $("#first option:selected").text();
            var second_text = $("#second option:selected").text();

            if(first_text == '--Select--')
            {
                first_text = '';
            }

            if(second_text == '--Select--')
            {
                second_text = '';
            }

             $.ajax({
                url:"{{ route('front.compatitors.result') }}",
                type: 'post',
                data: {
                    'companies': companies,
                    'company_id': company_id,
                    'year' : year,
                    'first': first,
                    'second': second,
                    'first_text': first_text,
                    'second_text': second_text,
                    "_token": "{{ csrf_token() }}"
                },
                success:function(response){
                    $('.default').hide();
                    $('#competitors-result').html('');
                    $('#competitors-result').html(response);
                },
                error:function(){
                    
                }
            }); 
        }

        $(".companies").change(function() 
        {
            $('#clear-companies-btn-0').hide();
            $('#clear-companies-btn-1').hide();
            $('#clear-companies-btn-2').hide();
            $('#clear-companies-btn-3').hide();
            $('#clear-companies-btn-4').hide();

            var companiesData = $('.companies').select2("data");

            if(companiesData != ''){
                $.each(companiesData, function( index, value ) {
                    $('#clear-companies-btn-'+index).show();
                    $('#clear-all-btn').show();
                    $('#clear-companies-btn-'+index).text(value.text +' x');
                    $('#clear-companies-btn-'+index).attr('data-id',index);
                });
            }
        });

        $(".year ").change(function() {
            if($(this).val() != ''){
                $('#clear-year-btn').show();
                $('#clear-all-btn').show();
                $('#clear-year-btn').text($("#year option:selected").text()+ ' x');
            }else{
                $('#clear-year-btn').hide();
            }
        });

        $(".first ").change(function() {
            if($(this).val() != ''){
                $('#clear-first-btn').show();
                $('#clear-all-btn').show();
                $('#clear-first-btn').text($("#first option:selected").text()+ ' x');
            }else{
                $('#clear-first-btn').hide();
            }
        });

        $(".second ").change(function() {
            if($(this).val() != ''){
                $('#clear-second-btn').show();
                $('#clear-all-btn').show();
                $('#clear-second-btn').text($("#second option:selected").text()+ ' x');
            }else{
                $('#clear-second-btn').hide();
            }
        });

        $('#clear-all-btn').click(function(){
            location.reload();
        });

        // Clear company button
        $('.company-tag').click(function(){
            var text = $(this).text();
            var idToRemove = text.split(' ')[0];
            var $select = $('.companies');
            var values = $select.val();

            var default_company = $('#company_symbol').val();

            if (idToRemove != default_company) {
                if(values.length > 1){
                    if (values) {
                        var i = values.indexOf(idToRemove);
                        if (i >= 0) {
                            values.splice(i, 1);
                            $select.val(values).change();
                        }
                    }
                }
            }else{
                alert("Default company can't be remove");
            }
        });
        // Clear company button

        $('#clear-year-btn').click(function(){
            if ($('#year').val() != '') {
                $("#year").val('');
                $("#clear-year-btn").css('display', 'none');
                
                getFilterData();
            }
            if($('#year').val() == '' && $('#first').val() == '' && $('#second').val() == '')
            {
                location.reload();
            }
        });

        $('#clear-first-btn').click(function(){
            if ($('#first').val() != '') {
                $("#first").val('');
                $("#clear-first-btn").css('display', 'none');

                getFilterData();
            }

            if($('#year').val() == '' && $('#first').val() == '' && $('#second').val() == '')
            {
                location.reload();
            }
        });

        $('#clear-second-btn').click(function(){
            if ($('#second').val() != '') {
                $("#second").val('');
                $("#clear-second-btn").css('display', 'none');

                getFilterData();
            }

            if($('#year').val() == '' && $('#first').val() == '' && $('#second').val() == '')
            {
                location.reload();
            }
        });
</script>
</body>

</html>