<div class="is-fixed click-to-call d-lg-block d-none">
    <a href="#call" class="click-to-call-trigger position-fixed action-icon-1 rounded">
        <span class="position-relative text-center h-100 d-flex">
            <i class="las la-phone la-3x align-self-center w-100 text-white"></i>
        </span>
    </a>

    <div id="call-form">
        <form id="click-to-call-pad" class="form form-horizontal ajax_form" action="{{ route('voip.click-to-call') }}" method="POST">
            {{ csrf_field() }}

            <div class="form-group row">
                <div class="col-md-12">
                    <input type="tel" name="phone_number" id="phone_number" class="form-control" placeholder="{{ __('content.international_number') }}">
                </div>
            </div>
                  
            <div class="alert alert-success none" role="alert">
                <span class="mb-0"></span>
            </div>
            
            <div class="alert alert-secondary none" role="alert">
                <span class="mb-0"></span>
            </div>

            <div class="form-group row">
                <div class="col-md-12">
                    <div class="key_num float-left">
                        <div class="num pointer">
                            <div class="txt text-center"> 1 </div>
                        </div>
                    </div>
                    <div class="key_num float-left">
                        <div class="num pointer">
                            <div class="txt text-center"> 2 <span class="x-small text-secondary"> <p class="mb-0">ABC</p> </span> </div>
                        </div>
                    </div>
                    <div class="key_num float-left">
                        <div class="num pointer">
                            <div class="txt text-center"> 3 <span class="x-small text-secondary"> <p class="mb-0">DEF</p> </span> </div>
                        </div>
                    </div>
                    <div class="key_num float-left">
                        <div class="num pointer">
                            <div class="txt text-center"> 4 <span class="x-small text-secondary"> <p class="mb-0">GHI</p> </span> </div>
                        </div>
                    </div>
                    <div class="key_num float-left">
                        <div class="num pointer">
                            <div class="txt text-center"> 5 <span class="x-small text-secondary"> <p class="mb-0">JKL</p> </span> </div>
                        </div>
                    </div>
                    <div class="key_num float-left">
                        <div class="num pointer">
                            <div class="txt text-center"> 6 <span class="x-small text-secondary"> <p class="mb-0">MNO</p> </span> </div>
                        </div>
                    </div>
                    <div class="key_num float-left">
                        <div class="num pointer">
                            <div class="txt text-center"> 7 <span class="x-small text-secondary"> <p class="mb-0">PQRS</p> </span> </div>
                        </div>
                    </div>
                    <div class="key_num float-left">
                        <div class="num pointer">
                            <div class="txt text-center"> 8 <span class="x-small text-secondary"> <p class="mb-0">TUV</p> </span> </div>
                        </div>
                    </div>
                    <div class="key_num float-left">
                        <div class="num pointer">
                            <div class="txt text-center"> 9 <span class="x-small text-secondary"> <p class="mb-0">WXYZ</p> </span> </div>
                        </div>
                    </div>
                    <div class="key_num float-left">
                        <div class="txt text-center">
                            *
                        </div>
                    </div>
                    <div class="key_num float-left">
                        <div class="num pointer">
                            <div class="txt text-center">
                                0 <span class="x-small text-secondary">
                                    <p class="mb-0">+</p>
                                </span>
                            </div>
                        </div>
                    </div>
                    <div class="key_num float-left">
                        <div class="txt text-center">
                            #
                        </div>
                    </div>
                </div>
            </div>

            <div class="form-group row mb-0">
                <div class="col-md-12">
                    <input class="btn btn-block btn-success" type="submit" value="{{ __('content.call') }}"/>
                </div>
            </div>
        </form>
    </div>
</div>