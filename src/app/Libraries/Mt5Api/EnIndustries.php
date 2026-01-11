<?php

namespace App\Libraries\Mt5Api;

class EnIndustries
{
    public const INDUSTRY_UNDEFINED = 0;

    //---
    //--- Basic Materials
    //---
    public const INDUSTRY_AGRICULTURAL_INPUTS = 1;

    public const INDUSTRY_ALUMINIUM = 2;

    public const INDUSTRY_BUILDING_MATERIALS = 3;

    public const INDUSTRY_CHEMICALS = 4;

    public const INDUSTRY_COKING_COAL = 5;

    public const INDUSTRY_COPPER = 6;

    public const INDUSTRY_GOLD = 7;

    public const INDUSTRY_LUMBER_WOOD = 8;

    public const INDUSTRY_INDUSTRIAL_METALS = 9;

    public const INDUSTRY_PRECIOUS_METALS = 10;

    public const INDUSTRY_PAPER = 11;

    public const INDUSTRY_SILVER = 12;

    public const INDUSTRY_SPECIALTY_CHEMICALS = 13;

    public const INDUSTRY_STEEL = 14;

    //--- enumeration borders
    public const INDUSTRY_BASIC_MATERIALS_FIRST = 1;

    public const INDUSTRY_BASIC_MATERIALS_LAST = 14;

    public const INDUSTRY_BASIC_MATERIALS_END = 50;

    //---
    //--- Communication Services
    //---
    public const INDUSTRY_ADVERTISING = 51;

    public const INDUSTRY_BROADCASTING = 52;

    public const INDUSTRY_GAMING_MULTIMEDIA = 53;

    public const INDUSTRY_ENTERTAINMENT = 54;

    public const INDUSTRY_INTERNET_CONTENT = 55;

    public const INDUSTRY_PUBLISHING = 56;

    public const INDUSTRY_TELECOM = 57;

    //--- enumeration borders
    public const INDUSTRY_COMMUNICATION_FIRST = 51;

    public const INDUSTRY_COMMUNICATION_LAST = 57;

    public const INDUSTRY_COMMUNICATION_END = 100;

    //---
    //--- Consumer Cyclical
    //---
    public const INDUSTRY_APPAREL_MANUFACTURING = 101;

    public const INDUSTRY_APPAREL_RETAIL = 102;

    public const INDUSTRY_AUTO_MANUFACTURERS = 103;

    public const INDUSTRY_AUTO_PARTS = 104;

    public const INDUSTRY_AUTO_DEALERSHIP = 105;

    public const INDUSTRY_DEPARTMENT_STORES = 106;

    public const INDUSTRY_FOOTWEAR_ACCESSORIES = 107;

    public const INDUSTRY_FURNISHINGS = 108;

    public const INDUSTRY_GAMBLING = 109;

    public const INDUSTRY_HOME_IMPROV_RETAIL = 110;

    public const INDUSTRY_INTERNET_RETAIL = 111;

    public const INDUSTRY_LEISURE = 112;

    public const INDUSTRY_LODGING = 113;

    public const INDUSTRY_LUXURY_GOODS = 114;

    public const INDUSTRY_PACKAGING_CONTAINERS = 115;

    public const INDUSTRY_PERSONAL_SERVICES = 116;

    public const INDUSTRY_RECREATIONAL_VEHICLES = 117;

    public const INDUSTRY_RESIDENT_CONSTRUCTION = 118;

    public const INDUSTRY_RESORTS_CASINOS = 119;

    public const INDUSTRY_RESTAURANTS = 120;

    public const INDUSTRY_SPECIALTY_RETAIL = 121;

    public const INDUSTRY_TEXTILE_MANUFACTURING = 122;

    public const INDUSTRY_TRAVEL_SERVICES = 123;

    //--- enumeration borders
    public const INDUSTRY_CONSUMER_CYCL_FIRST = 101;

    public const INDUSTRY_CONSUMER_CYCL_LAST = 123;

    public const INDUSTRY_CONSUMER_CYCL_END = 150;

    //---
    //--- Consumer Defensive
    //---
    public const INDUSTRY_BEVERAGES_BREWERS = 151;

    public const INDUSTRY_BEVERAGES_NON_ALCO = 152;

    public const INDUSTRY_BEVERAGES_WINERIES = 153;

    public const INDUSTRY_CONFECTIONERS = 154;

    public const INDUSTRY_DISCOUNT_STORES = 155;

    public const INDUSTRY_EDUCATION_TRAINIG = 156;

    public const INDUSTRY_FARM_PRODUCTS = 157;

    public const INDUSTRY_FOOD_DISTRIBUTION = 158;

    public const INDUSTRY_GROCERY_STORES = 159;

    public const INDUSTRY_HOUSEHOLD_PRODUCTS = 160;

    public const INDUSTRY_PACKAGED_FOODS = 161;

    public const INDUSTRY_TOBACCO = 162;

    //--- enumeration borders
    public const INDUSTRY_CONSUMER_DEF_FIRST = 151;

    public const INDUSTRY_CONSUMER_DEF_LAST = 162;

    public const INDUSTRY_CONSUMER_DEF_END = 200;

    //---
    //--- Energy
    //---
    public const INDUSTRY_OIL_GAS_DRILLING = 201;

    public const INDUSTRY_OIL_GAS_EP = 202;

    public const INDUSTRY_OIL_GAS_EQUIPMENT = 203;

    public const INDUSTRY_OIL_GAS_INTEGRATED = 204;

    public const INDUSTRY_OIL_GAS_MIDSTREAM = 205;

    public const INDUSTRY_OIL_GAS_REFINING = 206;

    public const INDUSTRY_THERMAL_COAL = 207;

    public const INDUSTRY_URANIUM = 208;

    //--- enumeration borders
    public const INDUSTRY_ENERGY_FIRST = 201;

    public const INDUSTRY_ENERGY_LAST = 208;

    public const INDUSTRY_ENERGY_END = 250;

    //---
    //--- Financial
    //---
    public const INDUSTRY_EXCHANGE_TRADED_FUND = 251;

    public const INDUSTRY_ASSETS_MANAGEMENT = 252;

    public const INDUSTRY_BANKS_DIVERSIFIED = 253;

    public const INDUSTRY_BANKS_REGIONAL = 254;

    public const INDUSTRY_CAPITAL_MARKETS = 255;

    public const INDUSTRY_CLOSE_END_FUND_DEBT = 256;

    public const INDUSTRY_CLOSE_END_FUND_EQUITY = 257;

    public const INDUSTRY_CLOSE_END_FUND_FOREIGN = 258;

    public const INDUSTRY_CREDIT_SERVICES = 259;

    public const INDUSTRY_FINANCIAL_CONGLOMERATE = 260;

    public const INDUSTRY_FINANCIAL_DATA_EXCHANGE = 261;

    public const INDUSTRY_INSURANCE_BROKERS = 262;

    public const INDUSTRY_INSURANCE_DIVERSIFIED = 263;

    public const INDUSTRY_INSURANCE_LIFE = 264;

    public const INDUSTRY_INSURANCE_PROPERTY = 265;

    public const INDUSTRY_INSURANCE_REINSURANCE = 266;

    public const INDUSTRY_INSURANCE_SPECIALTY = 267;

    public const INDUSTRY_MORTGAGE_FINANCE = 268;

    public const INDUSTRY_SHELL_COMPANIES = 269;

    //--- enumeration borders
    public const INDUSTRY_FINANCIAL_FIRST = 251;

    public const INDUSTRY_FINANCIAL_LAST = 269;

    public const INDUSTRY_FINANCIAL_END = 300;

    //---
    //--- Healthcare
    //---
    public const INDUSTRY_BIOTECHNOLOGY = 301;

    public const INDUSTRY_DIAGNOSTICS_RESEARCH = 302;

    public const INDUSTRY_DRUGS_MANUFACTURERS = 303;

    public const INDUSTRY_DRUGS_MANUFACTURERS_SPEC = 304;

    public const INDUSTRY_HEALTHCARE_PLANS = 305;

    public const INDUSTRY_HEALTH_INFORMATION = 306;

    public const INDUSTRY_MEDICAL_FACILITIES = 307;

    public const INDUSTRY_MEDICAL_DEVICES = 308;

    public const INDUSTRY_MEDICAL_DISTRIBUTION = 309;

    public const INDUSTRY_MEDICAL_INSTRUMENTS = 310;

    public const INDUSTRY_PHARM_RETAILERS = 311;

    //--- enumeration borders
    public const INDUSTRY_HEALTHCARE_FIRST = 301;

    public const INDUSTRY_HEALTHCARE_LAST = 311;

    public const INDUSTRY_HEALTHCARE_END = 350;

    //---
    //--- Industrials
    //---
    public const INDUSTRY_AEROSPACE_DEFENSE = 351;

    public const INDUSTRY_AIRLINES = 352;

    public const INDUSTRY_AIRPORTS_SERVICES = 353;

    public const INDUSTRY_BUILDING_PRODUCTS = 354;

    public const INDUSTRY_BUSINESS_EQUIPMENT = 355;

    public const INDUSTRY_CONGLOMERATES = 356;

    public const INDUSTRY_CONSULTING_SERVICES = 357;

    public const INDUSTRY_ELECTRICAL_EQUIPMENT = 358;

    public const INDUSTRY_ENGINEERING_CONSTRUCTION = 359;

    public const INDUSTRY_FARM_HEAVY_MACHINERY = 360;

    public const INDUSTRY_INDUSTRIAL_DISTRIBUTION = 361;

    public const INDUSTRY_INFRASTRUCTURE_OPERATIONS = 362;

    public const INDUSTRY_FREIGHT_LOGISTICS = 363;

    public const INDUSTRY_MARINE_SHIPPING = 364;

    public const INDUSTRY_METAL_FABRICATION = 365;

    public const INDUSTRY_POLLUTION_CONTROL = 366;

    public const INDUSTRY_RAILROADS = 367;

    public const INDUSTRY_RENTAL_LEASING = 368;

    public const INDUSTRY_SECURITY_PROTECTION = 369;

    public const INDUSTRY_SPEALITY_BUSINESS_SERVICES = 370;

    public const INDUSTRY_SPEALITY_MACHINERY = 371;

    public const INDUSTRY_STUFFING_EMPLOYMENT = 372;

    public const INDUSTRY_TOOLS_ACCESSORIES = 373;

    public const INDUSTRY_TRUCKING = 374;

    public const INDUSTRY_WASTE_MANAGEMENT = 375;

    //--- enumeration borders
    public const INDUSTRY_INDUSTRIALS_FIRST = 351;

    public const INDUSTRY_INDUSTRIALS_LAST = 375;

    public const INDUSTRY_INDUSTRIALS_END = 400;

    //---
    //--- Real Estate
    //---
    public const INDUSTRY_REAL_ESTATE_DEVELOPMENT = 401;

    public const INDUSTRY_REAL_ESTATE_DIVERSIFIED = 402;

    public const INDUSTRY_REAL_ESTATE_SERVICES = 403;

    public const INDUSTRY_REIT_DIVERSIFIED = 404;

    public const INDUSTRY_REIT_HEALTCARE = 405;

    public const INDUSTRY_REIT_HOTEL_MOTEL = 406;

    public const INDUSTRY_REIT_INDUSTRIAL = 407;

    public const INDUSTRY_REIT_MORTAGE = 408;

    public const INDUSTRY_REIT_OFFICE = 409;

    public const INDUSTRY_REIT_RESIDENTAL = 410;

    public const INDUSTRY_REIT_RETAIL = 411;

    public const INDUSTRY_REIT_SPECIALITY = 412;

    //--- enumeration borders
    public const INDUSTRY_REAL_ESTATE_FIRST = 401;

    public const INDUSTRY_REAL_ESTATE_LAST = 412;

    public const INDUSTRY_REAL_ESTATE_END = 450;

    //---
    //--- Technology
    //---
    public const INDUSTRY_COMMUNICATION_EQUIPMENT = 451;

    public const INDUSTRY_COMPUTER_HARDWARE = 452;

    public const INDUSTRY_CONSUMER_ELECTRONICS = 453;

    public const INDUSTRY_ELECTRONIC_COMPONENTS = 454;

    public const INDUSTRY_ELECTRONIC_DISTRIBUTION = 455;

    public const INDUSTRY_IT_SERVICES = 456;

    public const INDUSTRY_SCIENTIFIC_INSTRUMENTS = 457;

    public const INDUSTRY_SEMICONDUCTOR_EQUIPMENT = 458;

    public const INDUSTRY_SEMICONDUCTORS = 459;

    public const INDUSTRY_SOFTWARE_APPLICATION = 460;

    public const INDUSTRY_SOFTWARE_INFRASTRUCTURE = 461;

    public const INDUSTRY_SOLAR = 462;

    //--- enumeration borders
    public const INDUSTRY_TECHNOLOGY_FIRST = 451;

    public const INDUSTRY_TECHNOLOGY_LAST = 462;

    public const INDUSTRY_TECHNOLOGY_END = 500;

    //---
    //--- Utilities
    //---
    public const INDUSTRY_UTILITIES_DIVERSIFIED = 501;

    public const INDUSTRY_UTILITIES_POWERPRODUCERS = 502;

    public const INDUSTRY_UTILITIES_RENEWABLE = 503;

    public const INDUSTRY_UTILITIES_REGULATED_ELECTRIC = 504;

    public const INDUSTRY_UTILITIES_REGULATED_GAS = 505;

    public const INDUSTRY_UTILITIES_REGULATED_WATER = 506;

    //--- enumeration borders
    public const INDUSTRY_UTILITIES_FIRST = 501;

    public const INDUSTRY_UTILITIES_LAST = 506;

    public const INDUSTRY_UTILITIES_END = 550;

    //---
    //--- Commodities
    //---
    public const INDUSTRY_COMMODITIES_AGRICULTURAL = 551;

    public const INDUSTRY_COMMODITIES_ENERGY = 552;

    public const INDUSTRY_COMMODITIES_METALS = 553;

    public const INDUSTRY_COMMODITIES_PRECIOUS = 554;

    //--- enumeration borders
    public const INDUSTRY_COMMODITIES_FIRST = 551;

    public const INDUSTRY_COMMODITIES_LAST = 554;

    public const INDUSTRY_COMMODITIES_END = 600;

    //--- enumeration borders
    public const INDUSTRY_FIRST = 0;

    public const INDUSTRY_LAST = EnIndustries::INDUSTRY_COMMODITIES_LAST;
}
