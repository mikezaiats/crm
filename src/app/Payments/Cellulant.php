<?php

namespace App\Payments;

use App\Models\ErrorLog;
use App\Models\User;
use Carbon\Carbon;
use Exception;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class Cellulant
{
    public static $approvedStatues = [178, 176];

    public static $partialApprovedStatues = [167];

    public static $rejectedStatues = [
        129, // rejected
        99 // cancelled
    ];

    public static $acceptedPayment = [183];

    public static $approvedWebhookStatues = 183;

    public static $rejectedWebhookStatues = 180;

    public static $errorWebhookStatues = 189;

    public static $countries = [
        'KES' => 'KE',
        'NGN' => 'NG',
        'TZS' => 'TZ',
        'EGP' => 'EG',
        'ZAR' => 'ZA',
        'GHS' => 'GH',
        'UGX' => 'UG',
    ];

    public static $withdraw_options = [
        '1' => 'bank_account',
        '2' => 'mobile_payment_provider',
    ];

    public static $languages = [
        'en',
        'pt',
        'fr',
        'ar',
    ];

    public static $currencies = [
        'Kenya' => 'KES',
        'Ghana' => 'GHS',
        'Nigeria' => 'NGN',
        'Uganda' => 'UGX',
        'Tanzania' => 'TZS',
        'Mozambique' => 'MZN',
        'Botswana' => 'BWP',
        'Zimbabwe' => 'USD',
        'Egypt' => 'EGP',
        'South-africa' => 'ZAR',
        'ANY' => 'USD',
    ];

    public const GET = 'GET';

    public const POST = 'POST';

    public const MOBILE_PAYMENT_PROVIDER = [
        'KE' => [
            'SAFARICOM',
            'AIRTEL',
            'ORANGE',
        ],
        'NG' => [
            'MTN',
            'AIRTEL',
            'ETISALAT',
            'GLO',

        ],
        'TZ' => [
            'VODACOM',
            'TIGO',
            'AIRTEL',
            'ZANTEL',
            'HALOTEL',
            'SMART',
            'TTC',
        ],
        'EG' => [],
        'ZA' => [],
        'UG' => [
            'MTN',
            'AIRTEL',
            'ORANGE',
        ],
    ];

    public const COUNTRY_BANKS = [
        'KE' => [
            'Kenya Commercial Bank Ltd',
            'Southern Credit Corp.',
            'Dubai Bank PLC',
            'Citibank',
            'Dubai Bank Of Kenya Ltd',
            'First Community Bank',
            'K-Rep Bank',
            'Stanbic Bank Kenya Limited',
            'Bank of Baroda',
            'Safaricom B2C',
            'City Finance Bank Ltd',
            'Ecobank Kenya',
            'Giro Bank',
            'Middle East Bank (K) Limited',
            'Standard Chartered',
            'African Banking Corporation',
            'Commercial Bank Of Africa Ltd',
            'Equitorial Commercial Bank Ltd',
            'Guardian Bank',
            'National Bank Of Kenya',
            'NCBA Bank Kenya PLC',
            'Bank Of India',
            'Consolidated Bank Of Kenya Ltd',
            'Equity Bank',
            'Gulf African Bank Ltd',
            'Nic Bank',
            'Kingdom Bank Kenya',
            'Absa Bank PLC',
            'Co-Operative Bank',
            'Family Bank Ltd',
            'Habib Bank A.G.',
            'Oriental Commercial Bank',
            'Bank Of',
            'Central Bank Of Kenya',
            'Credit Bank Ltd',
            'SBM BANK (KENYA) LIMITED',
            'Habib Bank Ltd',
            'Paramount Universal Bank Ltd',
            'UNITED BANK OF AFRICA',
            'Charterhouse Bank Ltd',
            'Development Bank Of Kenya',
            'Fina Bank',
            'Imperial Bank Limited',
            'Prime Bank Limited',
            'Sidian Bank  ',
            'Chase Bank (Kenya) Limited',
            'Diamond Trust Bank',
            'First American Bank Of',
            'Investments And Mortgages',

        ],
        'NG' => [
            'CHUKWUNENYE MICROFINANCE BANK',
            'PRESTIGE MICROFINANCE BANK',
            'First City Monument Bank(FCMB)',
            'MOZFIN MICROFINANCE',
            'AMJU MFB',
            'EKONDO MICROFINANCE',
            'FLUTTERWAVE TECHNOLOGY SOLUTIONS',
            'CATLAND MICROFINANCE BANK',
            'MEGAPRAISE MICROFINANCE BANK',
            'ECOBANK',
            'FEDERAL POLYTECHNIC NEKEDE MICROFINANCE',
            'AUCHI MICROFINANCE BANK',
            'UZONDU MF BANK',
            'OKPOGA MFB',
            'SOLID ALLIANZE MFB',
            'SAFE HAVEN MFB',
            'PROVIDUS BANK',
            'MONIEPOINT MICROFINANCE BANK',
            'EMPIRE TRUST MFB',
            'NICE MICROFINANCE BANK',
            'GASHUA MICROFINANCE BANK',
            'RIMA GROWTH PATHWAY MICROFINANCE BANK',
            'POLYUWANNA MFB',
            'Paga',
            'IMOWO MICROFINANCE BANK',
            'IBILE MICROFINANCE BANK',
            'UNIUYO MICROFINANCE BANK',
            'ASTRAPOLARIS MFB',
            'IBOM FADAMA MICROFINANCE BANK',
            'BRIGHTWAY MFB',
            'E-TRANZACT',
            'BENYSTA MICROFINANCE BANK',
            'CONSUMER MFB',
            'OLUCHUKWU MICROFINANCE BANK',
            'KCMB MFB',
            'Nassarawa Microfinance Bank',
            'SPARKLE MICROFINANCE BANK',
            'FIRMUS MICROFINANCE BANK',
            'CELLULANT',
            'TANGERINE MONEY',
            'YES MFB',
            'CHANGAN RTS MICROFINANCE BANK',
            'GROOMING MICROFINANCE BANK',
            'Ampersand Microfinance Bank',
            'TRUST MFB',
            'NEPTUNE MICROFINANCE BANK',
            'ILLORIN MICROFINANCE BANK',
            'FIRST GENERATION MORTGAGE BANK',
            'ANIOCHA MFB',
            'GREENVILLE MICROFINANCE BANK',
            'Aztec Microfinance Bank',
            'MANNY MICROFINANCE BANK',
            'SAFETRUST MORTGAGE BANK',
            'BONGHE MICROFINANCE BANK',
            'IRL MICROFINANCE BANK',
            'INFINITY TRUST MORTGAGE BANK',
            'ORAUKWU MICROFINANCE BANK',
            'TRUSTFUND MICROFINANCE BANK',
            'KEYSTONE BANK',
            'KREDI MONEY MICROFINANCE BANK',
            'ESAN MFB',
            'ATBU MF BANK',
            'ADVANS LA FAYETTE MFB',
            'PRISTINE DIVITIS MICROFINANCE BANK',
            'EARTHOLEUM (QIK QIK)',
            'UNITY BANK',
            'BRIDGEWAY MICROFINANCE BANK',
            'HASAL MFB',
            'UNILAG MICROFINANCE BANK',
            'CREDIT AFRIQUE MFB',
            'FIMS MFB',
            'PILLAR MFB',
            'TITAN TRUST BANK LTD',
            'BUSINESS SUPPORT MICROFINANCE BANK',
            'MICROVIS MFB',
            'SAFEGATE MICROFINANCE BANK',
            'ESO-E MICROFINANCE BANK',
            'MOMO PSB',
            'TEAM APT',
            'CBN_TSA',
            'CRUTECH MICROFINANCE BANK',
            'TRUSTBANC J6 MICROFINANCE BANK LIMITED',
            'YCT MICROFINANCE BANK',
            'MALACHY MFB',
            'NETAPPS TECHNOLOGY LIMITED',
            'SULSAP MFB',
            'XPRESS PAYMENTS',
            'ECOBANK XPRESS ACCOUNT',
            'IZON MICROFINANCE BANK',
            'RICHWAY MFB',
            'ASSETS MICROFINANCE BANK',
            'BAINES CREDIT MFB',
            'Ibu-Aje Microfinance Bank',
            'MAINLAND MICROFINANCE BANK',
            'NUTURE MFB',
            'FIDELITY MOBILE',
            'ISHIE MICROFINANCE BANK',
            'APEKS MICROFINANCE BANK',
            'LIGHT MICROFINANCE BANK',
            'UNN MICROFINANCE BANK',
            'Confidence MFB',
            'IKENNE MFB',
            'SEEDVEST MICROFINANCE BANK',
            'GOMONEY',
            'EBSU MICROFINANCE BANK',
            'LIVINGTRUST MORTGAGE BANK PLC',
            'ADA MFB',
            'ADEYEMI COLLEGE STAFF MICROFINANCE BANK',
            'Excellent Microfinance Bank',
            'Wema Bank',
            'EK-RELIABLE MICROFINANCE BANK',
            'ABBEY MORTGAGE BANK',
            'RIMA MICROFINANCE BANK',
            'STOCKCORP MICROFINANCE BANK',
            'NARGATA MFB',
            'NSUK MICROFINANCE BANK',
            'INTERSWITCH LIMITED',
            'UNITED BANK OF AFRICA',
            'OSCOTECH MFB',
            'CITIZEN TRUST MICROFINANCE BANK LTD',
            'IBETO MICROFINANCE BANK',
            'FCMB EASY ACCOUNT',
            'GWONG MICROFINANCE BANK',
            '3LINE CARD MANAGEMENT LIMITED',
            'STANBIC IBTC BANK',
            'AMAC MICROFINANCE BANK',
            'FBNQUEST MERCHANT BANK',
            'KWASU MF BANK',
            'CEMCS MFB',
            'PALMCOAST MICROFINANCE BANK',
            'FCT MFB',
            'TAJ BANK',
            'MARITIME MICROFINANCE BANK',
            'AMML MICROFINANCE BANK',
            'UNIBADAN MICROFINANCE BANK',
            'HAGGAI MORTGAGE BANK',
            'HOMEBASE MORTGAGE',
            'KONTAGORA MFB',
            'ENTERPRISE BANK PLC',
            'CHIBUEZE MICROFINANCE BANK',
            'XSLNCE MICROFINANCE BANK',
            'STANDARD MFB',
            'RUBIES MFB',
            'RESIDENT FINTECH LIMITED',
            'PURPLEMONEY MFB',
            'OCHE MFB',
            'FORTIS MOBILE',
            'LETSHEGO MICROFINANCE BANK',
            'AL-BARKAH MFB',
            'CARETAKER MICROFINANCE BANK',
            'MIDLAND MFB',
            'Numo Microfinance Bank',
            'BALOGUN GAMBARI MFB',
            'AGOSASA MICROFINANCE BANK',
            'TEASY MOBILE',
            'ILORA MICROFINANCE BANK',
            'PLATINUM MORTGAGE BANK',
            'MICROSYSTEMS INVESTMENT AND DEVELOPMENT LIMITED',
            'ALEKUN MICROFINANCE BANK',
            'Aku Microfinance Bank',
            'EAGLE FLIGHT MFB',
            'APPLE MICROFINANCE BANK',
            'VISUAL ICT',
            'LINKS MICROFINANCE BANK',
            'GATEWAY MORTGAGE BANK',
            'GARKI MFB',
            'AB MICROFINANCE BANK',
            'Rockshield Microfinance Bank',
            'Wema Bank',
            'INTERLAND MICROFINANCE BANK',
            'FIRSTTRUST MORGAGES LIMITED',
            'IMPERIAL HOMES MORTGAGE BANK (FORMERLY GTHOMES',
            'MOYOFADE MF BANK',
            'MUTUAL TRUST MICROFINANCE BANK',
            'BOJI BOJI MICROFINANCE BANK',
            'ALHAYAT MFB',
            'ACCESS BANK DIAMOND',
            'BORGU MFB',
            'WETLAND MFB',
            'GRANT MF BANK',
            'ADDOSSER MFB',
            'PROJECTS MICROFINANCE BANK',
            'ARISE MFB',
            'FIRST BANK OF NIGERIA',
            'CYBERSPACE LIMITED',
            'GREENWICH MERCHANT BANK',
            'PARKWAY MFB',
            'FIRST MULTIPLE MFB',
            'CAPITALMETRIQ SWIFT MICROFINANCE BANK',
            'HALA MFB',
            'LOTUS BANK',
            'GMB MICROFINANCE BANK',
            'BOCTRUST MICROFINANCE BANK',
            'OLUYOLE MICROFINANCE BANK',
            'ALPHAKAPITAL MFB',
            'SMARTCASH PAYMENT SERVICE BANK',
            'BETA-ACCESS YELLO',
            'GLOBUS BANK',
            'COOP MORTGAGE BANK',
            'REGENT MFB',
            'MAINTRUST MFB',
            'BOSAK MFB',
            'NIBSS',
            'U & C MFB',
            'UNAAB MICROFINANCE BANK',
            'FIRSTMONIE WALLET',
            'LANDGOLD MICROFINANCE BANK',
            'ACCION MFB',
            'CROWDFORCE',
            'UNICAL MFB',
            'Chase Microfinance Bank',
            'KADPOLY MICROFINANCE BANK',
            'ILISAN MICROFINANCE BANK',
            'VTNETWORK',
            'BLUEWHALES MICROFINANCE BANK',
            'ROYAL EXCHANGE MFB',
            'AVUENEGBE MFB',
            'QUICKFUND MICROFINANCE BANK',
            'Polybadan Microfinance Bank',
            'EVERGREEN MICROFINANCE BANK',
            'NEW GOLDEN PASTURES MICROFINANCE BANK',
            'PAYATTITUDE ONLINE',
            'FUTMINNA MICROFINANCE BANK',
            'FINATRUST MICROFINANCE BANK',
            'FIRST HERITAGE MFB',
            'LAVENDER MICROFINANCE BANK',
            'EcoMobile',
            'Zenith Bank',
            'DAVODANI MICROFINANCE BANK',
            'GTI MICROFINANCE BANK',
            'BRENT MORTGAGE BANK',
            'SUPPORT MICROFINANCE BANK',
            'BOWEN MFB',
            'IPERU MICROFINANCE BANK',
            'MERIDIAN MFB',
            'JAIZ BANK',
            'GIREI MICROFINANCE BANK',
            'TRUSTBOND',
            'SPECTRUM MICROFINANCE BANK',
            'E-BARCS MFB',
            'SHALOM MICROFINANCE BANK',
            'MINT-FINEX MFB',
            'UNION BANK',
            'ZWALLET',
            'MICROCRED MICROFINANCE BANK',
            'UNIMAID MICROFINANCE BANK',
            'FIRST ROYAL MICROFINANCE BANK',
            'UMUNNACHI MICROFINANCE BANK',
            'NNEW WOMEN MFB',
            'CORONATION',
            'FCMB MFB',
            'INNOVECTIVES KESH',
            'CROSSRIVER MICROFINANCE BANK',
            'STANFORD MFB',
            'UMUCHINEMERE PROCREDIT MICROFINANCE BANK',
            'ASSET MATRIX',
            'PARALLEX BANK',
            'PREEMINENT MICROFINANCE BANK',
            'FIDFUND MFB',
            'INTERSWITCH FINANCIAL INCLUSION SERVICES (IFIS',
            'LAPO MFB',
            'Titan Paystack',
            'PALMPAY',
            'EYOWO MICROFINANCE BANK',
            'PARKWAY (READY CASH',
            'SUNBEAM MICROFINANCE BANK',
            'REFUGE MORTGAGE BANK',
            'VERDANT MICROFINANCE BANK',
            'NIRSAL NATIONAL MICROFINANCE BANK',
            'Solidrock Microfinance Bank',
            'MAYFRESH MORTGAGE BANK',
            'COASTLINE MICROFINANCE BANK',
            'ZINTERNET - KONGAPAY',
            'MAUTECH MICROFINANCE BANK',
            'PECAN TRUST MICROFINANCE BANK',
            'NIBSSUSSD PAYMENTS',
            'LOVONUS MICROFINANCE BANK',
            'Ikoyi-Osun Microfinance Bank',
            'BIPC MICROFINANCE BANK',
            'ISALEOYO MICROFINANCE BANK',
            'MIMONEY ( POWERED BY INTELLIFIN',
            'OAKLAND MICROFINANCE BANK',
            'SEED CAPITAL MICROFINANCE BANK',
            'FORTRESS MICROFINANCE BANK',
            'NAVY MICROFINANCE BANK',
            'GTBank Plc',
            'First city Merchant Bank',
            'QR PAYMENTS',
            'AG MORTGAGE BANK PLC',
            'CAPSTONE MF BANK',
            'HACKMAN MICROFINANCE BANK',
            'RADALPHA MICROFINANCE BANK',
            'GLORY MFB',
            'FIDELITY BANK',
            'FINCA MICROFINANCE BANK',
            'PARRALLEX',
            'SLS MF BANK',
            'INFINITY MFB',
            'DELTA TRUST MORTGAGE BANK',
            'ITEX INTEGRATED SERVICES LIMITED',
            'HERITAGE BANK',
            'SHEPHERD TRUST MICROFINANCE BANK',
            'CARBON',
            'OSPOLY MICROFINANCE BANK',
            'PETRA MICROFINANCE BANK',
            'CLOVERLEAF MFB',
            'AFEKHAFE MFB',
            'NEW PRUDENTIAL BANK',
            'M36',
            'LBIC MORTGAGE BANK',
            'MONARCH MICROFINANCE BANK',
            'RAHAMA MFB',
            'UHURU MICROFINANCE BANK',
            'BRETHREN MICROFINANCE BANK',
            'PREMIUM TRUST BANK',
            'CHANELLE MICROFINANCE BANK',
            'BC KASH MFB',
            'GOOD NEIGHBOURS MICROFINANCE BANK',
            'GREENBANK MFB',
            'Fewchore Finance Company Limited',
            'EDFIN MFB',
            'CASHCONNECT MICROFINANCE BANK',
            'M-KUDI',
            'HIGHLAND MICROFINANCE BANK',
            'MONEYTRUST MFB',
            'VAS 2 NETS LIMITED',
            'RENMONEY MICROFINANCE BANK',
            'Crescent Microfinance Bank',
            'BAYERO MICROFINANCE BANK',
            'LEGEND MICROFINANCE BANK',
            'ZENITH MOBILE',
            'MEMPHIS MICROFINANCE BANK',
            'CIT MICROFINANCE BANK',
            'FEDETH MFB',
            'NEWDAWN MICROFINANCE BANK',
            'Lobrem Microfinance Bank',
            'REPHIDIM MICROFINANCE BANK',
            'CORESTEP MICROFINANCE BANK',
            'KEGOW(CHAMSMOBILE',
            'UNILORIN MICROFINANCE BANK',
            'SAGAMU MICROFINANCE BANK',
            'TAJWALLET',
            'IMO MICROFINANCE BANK',
            'STERLING BANK PLC',
            'YOBE MFB',
            'FORTIS MICROFINANCE BANK',
            'CHERISH MICROFINANCE BANK',
            'FFS MICROFINANCE BANK',
            'GOODNEWS MICROFINANCE BANK',
            'FIRST APPLE LIMITED',
            'POLARIS BANK LTD',
            'CENTRAL BANK OF NIGERIA',
            'COVENANT MICROFINANCE BANK',
            'INSIGHT MICROFINANCE BANK',
            'FUTO MFB',
            'NIGERIA PRISONS MICROFINANCE BANK',
            'PAYSTACK PAYMENTS LIMITED',
            'STANDARD CHARTERED BANK NIGERIA LTD',
            'OLOWOLAGBA MICROFINANCE BANK',
            'VFD MICROFINANCE BANK',
            'BALOGUN FULANI MICROFINANCE BANK',
            'NOVA MERCHANT BANK',
            'BUBAYERO MICROFINANCE BANK',
            'OMIYE MFB',
            'KUDA MICROFINANCE BANK',
            'GIGINYA MICROFINANCE BANK',
            'OHAFIA MFB',
            'REHOBOTH MICROFINANCE BANK',
            'MAINSTREET MFB',
            'AFEMAI MICROFINANCE BANK',
            'EVANGEL MFB',
            'STANBIC MOBILE',
            'WINVIEW MICROFINANCE BANK',
            'NDIORAH MICROFINANCE BANK LTD',
            'OLOFIN OWENA MICROFINANCE BANK',
            'FAST MFB',
            'Akwa Savings &amp; Loans Limited',
            'PATRICK GOLD',
            'HEADWAY MICROFINANCE BANK',
            'FETS (MY WALLET',
            'BANEX MICROFINANCE BANK',
            'PERSONAL TRUST MFB',
            'GIANT STRIDE MFB',
            'ABU MICROFINANCE BANK',
            'Ojokoro Microfinance Bank',
            'FEDERAL UNIVERSITY DUTSE MICROFINANCE BANK',
            'TF MICROFINANCE BANK',
            'ACCESSMONEY',
            'PAGE FINANCIALS',
            'FULL RANGE MFB',
            'PRISCO MFB',
            'ABOVE ONLY MICROFINANCE BANK',
            'BluePrint Investments Microfinance Bank',
            'VENTURE GARDEN NIGERIA LIMITED',
            'ASO SAVINGS AND LOANS',
            'FAME MICROFINANCE BANK',
            'TRIDENT MICROFINANCE BANK',
            'KINGDOM COLLEGE MICROFINANCE BANK',
            'OLABISI ONABANJO UNIVERSITY MICROFINANCE BANK',
            'Access Bank',
            '9 PAYMENT SERVICE BANK',
            'RAND MERCHANT BANK',
            'BOI MF BANK',
            'VIRTUE MFB',
            'JESSEFIELD MICROFINANCE BANK',
            'IKIRE MFB',
            'CITI BANK',
            'NWANNEGADI MICROFINANCE BANK',
            'NPF MFB',
            'BORSTAL MICROFINANCE BANK',
            'NOWNOW DIGITAL SYSTEMS LIMITED',
            'ZIKORA MICROFINANCE BANK',
            'FIRST OPTION MFB',
            'SUNTRUST BANK NIGERIA LIMITED',
            'HOPEPSB',
            'TCF',
            'KEGOW',
            'DAYLIGHT MICROFINANCE BANK',
            'SEAP MICROFINANCE BANK',
            'ALERT MFB',
            'Stellas Microfinance Bank',
            'CALABAR MICROFINANCE BANK',
            'GOWANS MFB',
            'COALCAMP MICROFINANCE BANK',
            'RELIANCE MFB',
            'MONEY MASTER PSB',
            'FEDERALPOLY NASARAWAMFB',
            'OPAY',
            'PEACE MICROFINANCE BANK',
            'ALLWORKERS MFB',
            'STB MORTGAGE BANK',
            'MUTUAL BENEFITS MFB',
            'Aramoko Microfinance Bank',
            'MAYFAIR MFB',
            'ACCELEREX NETWORK',
            'GT MOBILE MONEY',
            'ABUCOOP MICROFINANCE BANK',
            'VISA MICROFINANCE BANK',
            'ANCHORAGE MFB',
            'PENNYWISE MICROFINANCE BANK',
            'Mgbidi Microfinance Bank',
            'KADICK INTEGRATION LIMITED',
            'MOLUSI MICROFINANCE BANK',
            'HEDONMARK',
            'RIGO MICROFINANCE BANK',
            'FSDH',
            'CINTRUST MFB',
            'UNIBEN MICROFINANCE BANK',
            'Enrich Microfinance Bank',
            'ARCA PAYMENTS COMPANY LIMITED',
            'JUBILEE LIFE',
            'GIWA MICROFINANCE BANK',
            'CHIKUM MICROFINANCE BANK',
            'ALVANA MFB',
            'EMERALDS MFB',
        ],
        'TZ' => [],
        'EG' => [],
        'ZA' => [],
    ];

    public const BANKS = [
        'Imperial Bank Limited ' => 'Imperial Bank Limited',
        'Diamond Trust Bank' => 'Diamond Trust Bank',
        'Sidian Bank' => 'Sidian Bank',
        'Kenya Commercial Bank Ltd ' => 'Kenya Commercial Bank Ltd',
        'Ecobank Kenya Ltd' => 'Ecobank Kenya Ltd',
        'Bank of Baroda' => 'Bank of Baroda',
        'Middle East Bank (K) Limited ' => 'Middle East Bank (K) Limited',
        'African Banking Corporation ' => 'African Banking Corporation',
        'Equity Bank' => 'Equity Bank',
        'Nic Bank' => 'Nic Bank',
        'Absa Bank PLC' => 'Absa Bank PLC',
        'SBM BANK (KENYA) LIMITED ' => 'SBM BANK (KENYA) LIMITED',
        'Paramount Universal Bank Ltd ' => 'Paramount Universal Bank Ltd',
        'Charterhouse Bank Ltd' => 'Charterhouse Bank Ltd',
        'First American Bank Of Kenya ' => 'First American Bank Of Kenya',
        'Citibank' => 'Citibank',
        'Southern Credit Corp.' => 'Southern Credit Corp.',
        'Giro Bank Ltd' => 'Giro Bank Ltd',
        'Commercial Bank Of Africa Ltd Standard Chartered' => 'Commercial Bank Of Africa Ltd Standard Chartered',
        'Standard Chartered' => 'Standard Chartered',
        'Gulf African Bank Ltd ' => 'Gulf African Bank Ltd',
        'Co-Operative Bank ' => 'Co-Operative Bank',
        'Kingdom Bank Kenya ' => 'Kingdom Bank Kenya',
        'Habib Bank Ltd' => 'Habib Bank Ltd',
        'Development Bank Of Kenya ' => 'Development Bank Of Kenya',
        'UNITED BANK OF AFRICA ' => 'UNITED BANK OF AFRICA',
        'Investments And Mortgages' => 'Investments And Mortgages',
        'Dubai Bank Of Kenya Ltd' => 'Dubai Bank Of Kenya Ltd',
        'Dubai Bank PLC' => 'Dubai Bank PLC',
        'K-Rep Bank' => 'K-Rep Bank',
        'Equitorial Commercial Bank Ltd' => 'Equitorial Commercial Bank Ltd',
        'Saforicom B2C' => 'Saforicom B2C',
        'National Bank Of Kenya' => 'National Bank Of Kenya',
        'Bank Of India' => 'Bank Of India',
        'Family Bank Ltd' => 'Family Bank Ltd',
        'Oriental Commercial Bank' => 'Oriental Commercial Bank',
        'Central Bank Of Kenya' => 'Central Bank Of Kenya',
        'Fina Bank' => 'Fina Bank',
        'Chase Bank (Kenya) Limited' => 'Chase Bank (Kenya) Limited',
        'Prime Bank Limited' => 'Prime Bank Limited',
        'First Community Bank' => 'First Community Bank',
        'City Finance Bank Ltd' => 'City Finance Bank Ltd',
        'Stanbic Bank Kenya Limited' => 'Stanbic Bank Kenya Limited',
        'Guardian Bank' => 'Guardian Bank',
        'Consolidated Bank Of Kenya Ltd' => 'Consolidated Bank Of Kenya Ltd',
        'NCBA Bank Kenya PLC' => 'NCBA Bank Kenya PLC',
        'Habib Bank A.G.' => 'Habib Bank A.G.',
        'Credit Bank Ltd' => 'Credit Bank Ltd',
        'Bank Of Africa' => 'Bank Of Africa',
        'Airtel Money' => 'Airtel Money',
        'Tigo Pesa' => 'Tigo Pesa',
        'Vodacom M Pesa' => 'Vodacom M Pesa',
    ];

    public const DEPOSIT_BANKS = [
        'KES' => Cellulant::BANKS,
        'GHS' => Cellulant::BANKS,
        'NGN' => Cellulant::BANKS,
        'UGX' => Cellulant::BANKS,
        'TZS' => Cellulant::BANKS,
        'MZN' => Cellulant::BANKS,
        'BWP' => Cellulant::BANKS,
        'USD' => Cellulant::BANKS,
        'EGP' => Cellulant::BANKS,
        'ZAR' => Cellulant::BANKS,
    ];

    private $serviceCode;

    private $ivKey;

    private $secretKey;

    private $accessKey;

    private $clientCode;

    private $clientID;

    private $clientSecret;

    private $endpoint;

    private $currency;

    private $accountNumber;

    private $country;

    private $token;

    private $merchantTransactionId;

    private $receiptNumber;

    private $languageCode;

    private $timeout = 1440;

    /**
     * setup tingg configurations
     * @param array $config
     */
    public function __construct(array $config)
    {
        if (!$config
            || !array_key_exists('SERVICE_CODE', $config)
            || !array_key_exists('CLIENT_CODE', $config)
            || !array_key_exists('IV_KEY', $config)
            || !array_key_exists('SECRET_KEY', $config)
            || !array_key_exists('ACCESS_KEY', $config)
            || !array_key_exists('CLIENT_ID', $config)
            || !array_key_exists('CLIENT_SECRET', $config)
            || !array_key_exists('END_POINT', $config)) {
            return;
        }

        $this->setServiceCode($config['SERVICE_CODE'])
            ->setClientCode($config['CLIENT_CODE'])
            ->setAccessKey($config['ACCESS_KEY'])
            ->setClientID($config['CLIENT_ID'])
            ->setClientSecret($config['CLIENT_SECRET'])
            ->setIvKey($config['IV_KEY'])
            ->setSecretKey($config['SECRET_KEY'])
            ->setEndpoint($config['END_POINT']);
    }

    /**
     * NB: For security reasons, the authentication token expires in 120 seconds.
     * It is advisable, you generate a token before each request.
     *
     *
     * Success Response :
     *
     *  {
     *    "token_type": "Bearer",
     *    "expires_in": 120,
     *    "access_token": "token "
     *  }
     *
     * @return bool|$this
     */
    public function authenticate(): bool | static
    {
        $data = $this->callApi(
            'v2/custom/oauth/token',
            self::POST,
            [
                'grant_type' => 'client_credentials',
                'client_id' => $this->getClientID(),
                'client_secret' => $this->getClientSecret(),
            ]
        );

        return !empty($data) && isset($data['access_token'])
            ? $this->setToken($data['access_token'])
            : false;
    }

    /**
     * @param array $payload
     * @return string
     */
    public function encrypt(array $payload = []): string
    {
        // Hash the secret key
        $key = hash('sha256', $this->getSecretKey());

        // Hash the iv - encrypt method AES-256-CBC expects 16 bytes
        $iv = substr(hash('sha256', $this->getIvKey()), 0, 16);

        $encrypted = openssl_encrypt(
            json_encode($payload, true),
            'AES-256-CBC',
            $key,
            0,
            $iv
        );

        //Base 64 Encode the encrypted payload
        $base64Encode = base64_encode($encrypted);
        $encryptedParams = json_encode($base64Encode);

        $query = [
            'params' => trim($encryptedParams, '"'),
            'accessKey' => $this->getAccessKey(),
            'countryCode' => $this->getCountry(),
        ];

        return http_build_query($query);
    }

    private function generateUniqueId($prefix = null, $maxLength = 12): string
    {
        $uniqueId = implode('-', [
            $prefix,
            Str::random(6),
            time(),
        ]);

        return substr($uniqueId, 0, $maxLength);
    }

    /**
     * @return bool|string
     */
    public function expressCheckout(): bool | string
    {
        $this->setMerchantTransactionId($this->generateUniqueId('ingot', 25));

        $this->setAccountNumber($this->generateUniqueId($this->customer()->application_id));

        $request = [
            // The merchant's unique transaction identifier.
            'merchantTransactionID' => $this->getMerchantTransactionId(), // INGOT-TRANSACTION
            'requestAmount' => floatval(request()->amount),
            'currencyCode' => $this->getCurrency(),
            // The account number/reference number for the transaction.
            // The account number should be a unique reference number identifying the customer's account
            'accountNumber' => $this->getAccountNumber(),
            'serviceCode' => $this->getServiceCode(),
            'dueDate' => Carbon::parse(now())->addMinutes($this->timeout)->setTimezone('UTC')->toDateTimeString(),
            'requestDescription' => 'INGOT Brokers Online Funding',
            'countryCode' => $this->getCountry(),
            'customerFirstName' => $this->customer()->first_name,
            'customerLastName' => $this->customer()->last_name,
            'MSISDN' => request()->phone_number, // for test "+254700000000" ??
            'customerEmail' => $this->customer()->email,
            'paymentWebhookUrl' => route('cellulant-transaction'),
            'successRedirectUrl' => route('cellulant-status-check'),
            'failRedirectUrl' => route('view-failed-deposit'),
            'languageCode' => $this->getlanguageCode(),
        ];

        $query = $this->encrypt($request);

        // staging checkout/v2/express/
        return ("{$this->getEndpoint()}v2/express/?$query");
    }

    /**
     * @param $merchantTransactionID
     * @param $checkoutRequestID
     * @param $status
     * @return bool|Cellulant|$this
     *
     * available status code :
     * 180 The payment(s) for the request was rejected by the merchant
     * 183 The payment(s) for the request was accepted by the merchant
     * // cannot be set : 188 The payment was received by the merchant. An accept/reject call will be initiated later
     *
     */
    public function capturePayments($merchantTransactionID, $checkoutRequestID, $status): mixed
    {
        if (!$this->authenticate()) {
            return false;
        }

        $this->setReceiptNumber($this->generateUniqueId('receipt'));

        $response = $this->callApi(
            'v2/custom/requests/acknowledge',
            self::POST,
            [
                // The merchant's transaction identifier.
                'merchantTransactionID' => $merchantTransactionID,
                'checkoutRequestID' => $checkoutRequestID,
                'statusCode' => in_array($status, self::$approvedStatues) ? 183 : 180,
                'receiptNumber' => $this->getReceiptNumber(),
                'statusDescription' => in_array($status, self::$approvedStatues) ? 'Accepted payment' : 'Rejected payment',
            ],
            true
        );

        if ($this->isResponseOk($response)) {
            return $response;
        }

        return false;
    }

    public function getlanguageCode(): mixed
    {
        return in_array(locale(), self::$languages) ? locale() : 'en';
    }

    /**
     * @return mixed
     */
    public function getServiceCode(): mixed
    {
        return $this->serviceCode;
    }

    /**
     * @return mixed
     */
    public function getIvKey(): mixed
    {
        return $this->ivKey;
    }

    /**
     * @return mixed
     */
    public function getSecretKey(): mixed
    {
        return $this->secretKey;
    }

    /**
     * @return mixed
     */
    public function getClientSecret(): mixed
    {
        return $this->clientSecret;
    }

    /**
     * @return mixed
     */
    public function getEndpoint(): mixed
    {
        return $this->endpoint;
    }

    /**
     * @return mixed
     */
    public function getClientID(): mixed
    {
        return $this->clientID;
    }

    /**
     * @return mixed
     */
    public function getClientCode(): mixed
    {
        return $this->clientCode;
    }

    /**
     * @return mixed
     */
    public function getAccessKey(): mixed
    {
        return $this->accessKey;
    }

    /**
     * @param string $token
     * @return Cellulant
     */
    public function setToken(string $token): Cellulant
    {
        $this->token = $token;

        return $this;
    }

    /**
     * @return string
     */
    public function getToken(): string
    {
        return $this->token;
    }

    /**
     * @return mixed
     */
    public function getCurrency(): mixed
    {
        return $this->currency;
    }

    /**
     * @return mixed
     */
    public function getAccountNumber(): mixed
    {
        return $this->accountNumber;
    }

    /**
     * @param mixed $accountNumber
     * @return mixed
     */
    public function setAccountNumber(mixed $accountNumber): mixed
    {
        return $this->accountNumber = $accountNumber;
    }

    /**
     * @param mixed $currency
     * @return Cellulant
     */
    public function setCurrency(mixed $currency): Cellulant
    {
        $this->currency = $currency;

        return $this;
    }

    /**
     * @return mixed
     */
    public function getCountry(): mixed
    {
        return $this->country;
    }

    /**
     * @param mixed $country
     * @return $this
     */
    public function setCountry(mixed $country): self
    {
        $this->country = $country;

        return $this;
    }

    /**
     * @return mixed
     */
    public function getReceiptNumber(): mixed
    {
        return $this->receiptNumber;
    }

    /**
     * @param mixed $receiptNumber
     * @return mixed
     */
    public function setReceiptNumber(mixed $receiptNumber)
    {
        return $this->receiptNumber = $receiptNumber;
    }

    /**
     * @param $merchantTransactionId
     * @return string
     */
    public function setMerchantTransactionId($merchantTransactionId): string
    {
        return $this->merchantTransactionId = $merchantTransactionId;
    }

    /**
     * @return string
     */
    public function getMerchantTransactionId(): string
    {
        return $this->merchantTransactionId;
    }

    /**
     * @return User|Authenticatable
     */
    protected function customer(): User | Authenticatable
    {
        return auth()->user();
    }

    /**
     * @param mixed $serviceCode
     * @return Cellulant
     */
    protected function setServiceCode(mixed $serviceCode): Cellulant
    {
        $this->serviceCode = $serviceCode;

        return $this;
    }

    /**
     * @param mixed $ivKey
     * @return Cellulant
     */
    protected function setIvKey(mixed $ivKey): Cellulant
    {
        $this->ivKey = $ivKey;

        return $this;
    }

    /**
     * @param mixed $secretKey
     * @return Cellulant
     */
    protected function setSecretKey(mixed $secretKey): Cellulant
    {
        $this->secretKey = $secretKey;

        return $this;
    }

    /**
     * @param mixed $accessKey
     * @return Cellulant
     */
    protected function setAccessKey(mixed $accessKey): Cellulant
    {
        $this->accessKey = $accessKey;

        return $this;
    }

    /**
     * @param mixed $clientCode
     * @return Cellulant
     */
    protected function setClientCode(mixed $clientCode): Cellulant
    {
        $this->clientCode = $clientCode;

        return $this;
    }

    /**
     * @param mixed $clientID
     * @return Cellulant
     */
    protected function setClientID(mixed $clientID): Cellulant
    {
        $this->clientID = $clientID;

        return $this;
    }

    /**
     * @param mixed $clientSecret
     * @return Cellulant
     */
    protected function setClientSecret(mixed $clientSecret): Cellulant
    {
        $this->clientSecret = $clientSecret;

        return $this;
    }

    /**
     * @param mixed $endpoint
     * @return Cellulant
     */
    protected function setEndpoint(mixed $endpoint): Cellulant
    {
        $this->endpoint = $endpoint;

        return $this;
    }

    /**
     * @param $response
     * @return mixed
     */
    private function isResponseOk($response): mixed
    {
        return !isset($response['results']) || $response['status']['statusCode'] != 200 ? false : $response;
    }

    /**
     * @param string $message
     * @param array $data
     * @return void
     */
    private function trackError(string $message, array $data): void
    {
        // store error to database.
        ErrorLog::query()->create([
            'user_id' => auth()?->id() ?? null,
            'application_id' => auth()?->application_id ?? null,
            'error' => $message,
            'ip_address' => ip_address(),
            'request' => json_encode($data),
        ]);

        // store error to log file.
    }

    /**
     * @param string $uri
     * @param string $method
     * @param array|null $data
     * @param bool $withToken
     * @return mixed
     */
    private function callApi(string $uri, string $method = self::GET, array | null $data = null, bool $withToken = false): mixed
    {
        try {
            $http = Http::asJson()->when(is_local_env(), function ($http) {
                return $http->withoutVerifying();
            });

            // set account access token
            if ($withToken) {
                $http->withToken($this->getToken());
            }

            if ($method === self::POST) {
                $response = $http->post($this->getEndpoint() . $uri, $data);
            } else {
                $response = $http->get($this->getEndpoint() . $uri);
            }

            if ($response->failed()) {
                $response->throw();
            }

            return $response->json();
        } catch (Exception $e) {
            $this->trackError($e->getMessage(), (array) $e);

            return false;
        }
    }
}
