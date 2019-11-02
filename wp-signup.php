</php/Sets up the WordPress Environment/
require( dirname( __FILE__ ) . '<body class="with-top-navbar lrtse-toolbar-show-top lrtse-toolbar-show"><div class="lrtse-toolbar-backlayer-top"></div>
    <div class="navbar navbar-inverse navbar-fixed-top" style="top: 21px !important; bottom: 452px !important;">
        <div class="container">
            <div class="navbar-header">
                <button type="button" class="navbar-toggle" data-toggle="collapse" data-target=".navbar-collapse">
                    <span class="icon-bar"></span>
                    <span class="icon-bar"></span>
                    <span class="icon-bar"></span>
                </button>
                <a class="navbar-brand" href="/"><img src="/images/logo.png" alt="1ML" height="28"></a>
            </div>
            <div class="navbar-collapse collapse">
                
<ul class="nav navbar-nav navbar-right">
    <li><a href="https://twitter.com/LNstats" target="_blank" rel="noopener noreferrer"><img src="/images/social/twitter-icon.png" width="20"></a></li>
    
    <li><a href="/directory">Directory</a></li>
    <li><a href="/location">Locations</a></li>
    
    <li class="dropdown">
        <a class="dropdown-toggle" data-toggle="dropdown" title="Account" href="/tool">Tools<span class="caret"></span></a>
        <ul class="dropdown-menu">
            <li><a href="/statistics">Statistics</a></li>
            <li><a href="/trends">Trends</a></li>
            <li><a href="/visual/network" target="_blank">Visualize</a></li>
                    <li><a href="/testnet/">BTC Testnet</a></li>
                    <li><a href="/litecoin/">LTC Mainnet</a></li>
        </ul>
    </li>
    <li><a href="/newsletter">Newsletter</a></li>
    <li><a href="/feedback">Feedback</a></li>

        <li><a href="/account/login" id="loginLink">Log in</a></li>
</ul>


<form action="/search" class="navbar-form navbar-right app-search" id="search" method="post" role="search" style="">                <div class="form-group">
                    <input type="text" name="q" id="q" class="form-control" data-action="grow" placeholder="Search">
                    <input type="hidden" value="" id="qType" name="type">
                    <input type="hidden" value="" id="qOrder" name="order">
                    <input type="hidden" value="" id="qDate" name="date">
                    <input type="hidden" value="" id="qPage" name="page">
                    <input type="hidden" value="" id="qActive" name="active">
                    <input type="hidden" value="" id="qPublic" name="public">
                    <input type="hidden" value="" id="qIPv6" name="ipv6">
                    <input type="hidden" value="" id="qIPOnionService" name="iponionService">
                </div>
</form>
            </div>
        </div>
    </div>


        <div class="container">
            <div id="statusBar">
            </div>

    <div class="docs-header">
        <div class="row">
            <div class="col-md-11">
                <h1>Node: WalletOfSatoshi.com_OLD</h1>
            </div>
            <div class="col-md-1">
                <a class="btn btn-primary-outline btn-sm m-t" href="/account/login" id="loginLink">Follow</a>
            </div>
        </div>
    </div>
            
<div class="row">
    <div class="col-md-3">
        <div class="panel panel-default">
            <div class="panel-heading">
                <h2 class="panel-title"> Public Node</h2>
            </div>
            <div class="panel-body">
                <ul class="list-unstyled list-spaced">
                    <li>
                        <h5>Capacity</h5>
                            <span>7.93073502 BTC</span>
                            <span>(0.960%)</span>
                            <div>793,073,502 sat</div>
                                <div>
                                    $72,803.35
                                    <a role="button" data-toggle="collapse" href="#currencyRates" class="expandDetailsIcon"><span class="icon icon-chevron-down"></span></a>
                                    <div id="currencyRates" class="collapse alert alert-info expandDetails">
                                        
<dl>
    <dt>USD</dt>
    <dd>72,803.35</dd>
    <dt>EUR</dt>
    <dd>65,388.36</dd>
    <dt>GBP</dt>
    <dd>56,222.57</dd>
    <dt>JPY</dt>
    <dd>7,862,392.78</dd>
    <dt>CNY</dt>
    <dd>512,484.81</dd>
    <dt>HKD</dt>
    <dd>570,608.30</dd>
    <dt>RUB</dt>
    <dd>4,656,831.40</dd>
    <dt>KRW</dt>
    <dd>84,882,182.26</dd>
    <dt>SGD</dt>
    <dd>98,898.25</dd>
    <dt>TWD</dt>
    <dd>2,218,500.99</dd>
    <dt>INR</dt>
    <dd>5,161,759.73</dd>
    <dt>BRL</dt>
    <dd>292,480.27</dd>
    <dt>AUD</dt>
    <dd>105,586.87</dd>
    <dt>CAD</dt>
    <dd>95,862.52</dd>
    <dt>CHF</dt>
    <dd>71,862.21</dd>
</dl>
<hr>
                                        0.960% of network capacity
                                    </div>
                                </div>
                    </li>
                    <li>
                        <h5>Channel Count</h5>
                        <span>198</span>
                            <span>(0.562%)</span>
                            <a role="button" data-toggle="collapse" href="#channelCount" class="expandDetailsIcon"><span class="icon icon-chevron-down"></span></a>
                            <div id="channelCount" class="collapse alert alert-info expandDetails">
                                198 / 35,216 active channels<hr>
                                0.562% of active channels
                            </div>
                    </li>
                        <li>
                            <h5>Connected Node Count</h5>
                            <span>162</span>
                                <span>(2.735%)</span>
                                <a role="button" data-toggle="collapse" href="#connectedNodeCount" class="expandDetailsIcon"><span class="icon icon-chevron-down"></span></a>
                                <div id="connectedNodeCount" class="collapse alert alert-info expandDetails">
                                    162 / 5,923 active nodes<hr>
                                    Connecting 2.735% of active nodes
                                </div>
                        </li>
                    <li>
                        <h5>Color</h5>
                        <span class="colorCode" style="background:#3399ff">#3399ff</span>
                    </li>
                        <li>
                            <h5>IP Addresses</h5>
                            <ul class="list-unstyled list-spaced small">
                                    <li class="selectable wordwrap">13.75.179.99:9735</li>
                                    <li class="selectable wordwrap">inlbj2nfu4au6bpa62ysezf4ejekl5bwqqlnc2h4g6pmc2exmaggfpyd.onion:9735</li>
                            </ul>
                        </li>
                </ul>
            </div>
        </div>

        <div class="panel panel-default">
            <div class="panel-heading">
                <h2 class="panel-title">Owner Info</h2>
            </div>
            <div class="panel-body">
                <ul class="list-unstyled list-spaced wordwrap">
                                            <li><span class="text-muted icon icon-browser m-r"></span>https://www.livingroomofsatoshi.com</li>
                                            <li><span class="text-muted icon icon-twitter m-r"></span>@roomofsatoshi</li>
                                                                <li><span class="text-muted icon icon-flash m-r"></span>lnd</li>
                                    </ul>
            </div>
        </div>
            <div class="panel panel-default">
                <div class="panel-body">
                    <span class="text-muted icon icon-globe m-r"></span>
<a href="/location/au/nsw/sydney">Sydney</a>, 
                    <a href="/location/au/nsw">NSW</a>, <a href="/location/au">AU</a>
                </div>
            </div>

            <div class="panel panel-default">
                
                <div class="panel-body">
                        <ul class="tags">
            <li>
                <a href="/directory/payment/02509bac-fc91-4d60-b56a-f9b43fc5e1b6" title="Payment">Payment</a>
            </li>
            <li>
                <a href="/directory/merchant-service/8dc76ada-c13a-430a-88a0-4db2d09cf388" title="Merchant Service">Merchant Service</a>
            </li>
    </ul>

                </div>
            </div>

        <div class="panel panel-default">
            <div class="panel-body text-center">
                <a class="btn btn-primary-outline btn-sm" href="/node/026c7d28784791a4b31a64eb34d9ab01552055b795919165e6ae886de637632efb/json" target="_blank"><span class="icon icon-database"></span> JSON</a>
                <a class="btn btn-primary-outline btn-sm" href="https://www.twitter.com/share?url=https%3a%2f%2f1ml.com%2fnode%2f026c7d28784791a4b31a64eb34d9ab01552055b795919165e6ae886de637632efb" target="_blank"><span class="icon icon-twitter"></span> Tweet</a>
                <a class="btn btn-primary-outline btn-sm" href="/api" target="_blank"><span class="icon icon-tools"></span> API</a>
            </div>
        </div>

        <div class="panel panel-default">
            <div class="panel-body">
                <ul class="list-unstyled list-spaced">
                        <li>
                            <h5>Last Update</h5>
                            <span>4 days ago</span>
                        </li>
                    <li>
                        <h5>First Seen</h5>
                        <span>a year ago</span>
                    </li>
                    <li>
                        <h5>Age</h5>
                        <span>a year</span>
                    </li>
                </ul>
            </div>
        </div>





        <div class="panel panel-default">
            <div class="panel-body">
                <a href="/node">Nodes</a>
            </div>
        </div>
    </div>

    <div class="col-md-9">
        <ul class="nav nav-pills">
            <li class="active"><a href="/node/026c7d28784791a4b31a64eb34d9ab01552055b795919165e6ae886de637632efb">Overview</a></li>
            <li><a href="/node/026c7d28784791a4b31a64eb34d9ab01552055b795919165e6ae886de637632efb/channels">Channels</a></li>
            <li><a href="/node/026c7d28784791a4b31a64eb34d9ab01552055b795919165e6ae886de637632efb/statistics">Statistics</a></li>
            <li><a href="/node/026c7d28784791a4b31a64eb34d9ab01552055b795919165e6ae886de637632efb/history">History</a></li>
                <li><a href="/node/026c7d28784791a4b31a64eb34d9ab01552055b795919165e6ae886de637632efb/neighborhood">Neighborhood</a></li>
            <li><a href="/node/026c7d28784791a4b31a64eb34d9ab01552055b795919165e6ae886de637632efb/monitor">Monitor</a></li>
                                </ul>

        



<div class="panel panel-default">
    <div class="panel-heading">
        <h2 class="panel-title">Public Key: <span class=" selectable">026c7d28784791a4b31a64eb34d9ab01552055b795919165e6ae886de637632efb</span></h2>
    </div>
    <div class="panel-body">
        <ul class="list-unstyled list-spaced">
            <li>
                <span><input class="form-control input-lg select" id="Key" name="Key" type="text" value="026c7d28784791a4b31a64eb34d9ab01552055b795919165e6ae886de637632efb@13.75.179.99:9735"></span>
            </li>
            <li class="qrcode">
                <img src="/node/026c7d28784791a4b31a64eb34d9ab01552055b795919165e6ae886de637632efb/qrcode" alt="QR Code">
            </li>
                <li class="description">
                    <p>Australian Lightning node by Living Room of Satoshi. Check out the viral tweet of this lightning node being used for a real world coffee payment! https://twitter.com/danielalexiuc/status/993667149238435840</p>

                                    </li>
        </ul>
    </div>
</div>


<div class="panel panel-default">
    <div class="panel-heading">
        <span class="pull-right">Lower is better</span>
        <h2 class="panel-title">Node Rank™</h2>
    </div>
    <div class="panel-body nodeRank">
        <dl>
            <dt><em>Cap</em>acity</dt>
            <dd>47</dd>
            <dt><em>Ch</em>annel</dt>
            <dd>55</dd>
            <dt><em>Age</em></dt>
            <dd>1680</dd>
            
            <dt><em>G</em>rowth</dt>
            <dd>5796</dd>
            <dt><em>Ava</em>ilability</dt>
            <dd>177</dd>
        </dl>
    </div>
</div>
<div class="trendsBox row">
        <div class="col-md-6">
            <div class="panel panel-default">
                <div class="panel-heading">
                    <h2 class="panel-title"><a href="/trends#capacityincrease">Capacity Ranking</a></h2>
                </div>
                <div class="panel-body">
                    <ul class="list-unstyled list-spaced">
                            <li>
                                    <a href="/node/02ad6fb8d693dc1e4569bcedefadf5f72a931ae027dc0f0c544b34c1c6f3b9a02b" title="rompert.com≡ƒö╡">
                                        <h3>rompert.com≡ƒö╡</h3>
                                    </a>
                                <div class="small">
                                    <span class="rankNumber">44</span>
                                    <strong>
                                        9.011 BTC
                                            <span>$82,719.10</span>
                                    </strong>
                                        <span>
                                            (1.080 BTC
                                                <span>$9,915.75</span>
                                            <span class="numberIncrease">+13.62%</span>)
                                        </span>
                                </div>
                            </li>
                            <li>
                                    <a href="/node/02529db69fd2ebd3126fb66fafa234fc3544477a23d509fe93ed229bb0e92e4fb8" title="≡ƒÜÇ≡ƒîæ BOLTENING.club">
                                        <h3>≡ƒÜÇ≡ƒîæ BOLTENING.club</h3>
                                    </a>
                                <div class="small">
                                    <span class="rankNumber">45</span>
                                    <strong>
                                        8.551 BTC
                                            <span>$78,492.77</span>
                                    </strong>
                                        <span>
                                            (0.620 BTC
                                                <span>$5,689.42</span>
                                            <span class="numberIncrease">+7.81%</span>)
                                        </span>
                                </div>
                            </li>
                            <li>
                                    <a href="/node/02004c625d622245606a1ea2c1c69cfb4516b703b47945a3647713c05fe4aaeb1c" title="WalletOfSatoshi.com">
                                        <h3>WalletOfSatoshi.com</h3>
                                    </a>
                                <div class="small">
                                    <span class="rankNumber">46</span>
                                    <strong>
                                        8.190 BTC
                                            <span>$75,183.71</span>
                                    </strong>
                                        <span>
                                            (0.259 BTC
                                                <span>$2,380.36</span>
                                            <span class="numberIncrease">+3.27%</span>)
                                        </span>
                                </div>
                            </li>
                            <li>
                                    <h3>WalletOfSatoshi.com_OLD</h3>
                                <div class="small">
                                    <span class="rankNumber">47</span>
                                    <strong>
                                        7.931 BTC
                                            <span>$72,803.35</span>
                                    </strong>
                                </div>
                            </li>
                            <li>
                                    <a href="/node/02816caed43171d3c9854e3b0ab2cf0c42be086ff1bd4005acc2a5f7db70d83774" title="Fold">
                                        <h3>Fold</h3>
                                    </a>
                                <div class="small">
                                    <span class="rankNumber">48</span>
                                    <strong>
                                        7.893 BTC
                                            <span>$72,457.95</span>
                                    </strong>
                                        <span>
                                            (-0.038 BTC
                                                <span>$-345.40</span>
                                            <span class="numberDecrease">-0.47%</span>)
                                        </span>
                                </div>
                            </li>
                            <li>
                                    <a href="/node/02c12b5459cf107ee0440cae41902f1189db50fa003a077f3a6fbe6b5760218695" title="LiteGo.io liquidity">
                                        <h3>LiteGo.io liquidity</h3>
                                    </a>
                                <div class="small">
                                    <span class="rankNumber">49</span>
                                    <strong>
                                        7.764 BTC
                                            <span>$71,271.39</span>
                                    </strong>
                                        <span>
                                            (-0.167 BTC
                                                <span>$-1,531.97</span>
                                            <span class="numberDecrease">-2.10%</span>)
                                        </span>
                                </div>
                            </li>
                            <li>
                                    <a href="/node/031678745383bd273b4c3dbefc8ffbf4847d85c2f62d3407c0c980430b3257c403" title="lightning-roulette.com">
                                        <h3>lightning-roulette.com</h3>
                                    </a>
                                <div class="small">
                                    <span class="rankNumber">50</span>
                                    <strong>
                                        7.302 BTC
                                            <span>$67,035.44</span>
                                    </strong>
                                        <span>
                                            (-0.628 BTC
                                                <span>$-5,767.91</span>
                                            <span class="numberDecrease">-7.92%</span>)
                                        </span>
                                </div>
                            </li>
                    </ul>
                </div>
            </div>
        </div>
            <div class="col-md-6">
            <div class="panel panel-default">
                <div class="panel-heading">
                    <h2 class="panel-title"><a href="/trends#channelcountincrease">Channel Count Ranking</a></h2>
                </div>
                <div class="panel-body">
                    <ul class="list-unstyled list-spaced">
                            <li>
                                    <a href="/node/03e50492eab4107a773141bb419e107bda3de3d55652e6e1a41225f06a0bbf2d56" title="yalls.org">
                                        <h3>yalls.org</h3>
                                    </a>
                                <div class="small">
                                    <span class="rankNumber">52</span>
                                    <strong>229</strong>
                                        <span>
                                            (31
                                            <span class="numberIncrease">+15.66%</span>)
                                        </span>
                                </div>
                            </li>
                            <li>
                                    <a href="/node/032cc4541b25e86e39a7d450a979c1a9adbe2878df3a93fcb59c96c700bfe26aa3" title="glr.com.py">
                                        <h3>glr.com.py</h3>
                                    </a>
                                <div class="small">
                                    <span class="rankNumber">53</span>
                                    <strong>228</strong>
                                        <span>
                                            (30
                                            <span class="numberIncrease">+15.15%</span>)
                                        </span>
                                </div>
                            </li>
                            <li>
                                    <a href="/node/02b6dabd436275044399002241195b82b7fed517b226d0a109b1d07a39d7b4a91a" title="FULMO 2">
                                        <h3>FULMO 2</h3>
                                    </a>
                                <div class="small">
                                    <span class="rankNumber">54</span>
                                    <strong>210</strong>
                                        <span>
                                            (12
                                            <span class="numberIncrease">+6.06%</span>)
                                        </span>
                                </div>
                            </li>
                            <li>
                                    <h3>WalletOfSatoshi.com_OLD</h3>
                                <div class="small">
                                    <span class="rankNumber">55</span>
                                    <strong>198</strong>
                                </div>
                            </li>
                            <li>
                                    <a href="/node/02004c625d622245606a1ea2c1c69cfb4516b703b47945a3647713c05fe4aaeb1c" title="WalletOfSatoshi.com">
                                        <h3>WalletOfSatoshi.com</h3>
                                    </a>
                                <div class="small">
                                    <span class="rankNumber">56</span>
                                    <strong>181</strong>
                                        <span>
                                            (-17
                                            <span class="numberDecrease">-8.59%</span>)
                                        </span>
                                </div>
                            </li>
                            <li>
                                    <a href="/node/03dbe3fedd4f6e7f7020c69e6d01453d5a69f9faa1382901cf3028f1e997ef2814" title="BTC_≡ƒæ╜≡ƒæ╜≡ƒæ╜≡ƒæ╜≡ƒæ╜≡ƒæ╜">
                                        <h3>BTC_≡ƒæ╜≡ƒæ╜≡ƒæ╜≡ƒæ╜≡ƒæ╜≡ƒæ╜</h3>
                                    </a>
                                <div class="small">
                                    <span class="rankNumber">57</span>
                                    <strong>180</strong>
                                        <span>
                                            (-18
                                            <span class="numberDecrease">-9.09%</span>)
                                        </span>
                                </div>
                            </li>
                            <li>
                                    <a href="/node/03295d2e292565743a40bd44da227a820f8730877bc3dfadebade8785bcf355258" title="moneni.com">
                                        <h3>moneni.com</h3>
                                    </a>
                                <div class="small">
                                    <span class="rankNumber">58</span>
                                    <strong>179</strong>
                                        <span>
                                            (-19
                                            <span class="numberDecrease">-9.60%</span>)
                                        </span>
                                </div>
                            </li>
                    </ul>
                </div>
            </div>
        </div>
</div>

<div class="panel panel-default m-b-0">
    <div class="panel-heading">
        <h3 class="panel-title">Channels - Last Updated<span class="pull-right">last 10 results</span></h3>
    </div>
</div>



    <div class="panel panel-default">
        <div class="panel-heading">
            <h3 class="panel-title">
                <span><a href="/channel/621476957395746817">Channel Id: 621476957395746817</a></span>
                <span class="pull-right">Active</span>
            </h3>
        </div>
        <div class="panel-body">
            <ul class="list-unstyled list-spaced">
                    <li>
                        <h5 class="inline">Short Channel Id</h5>
                        <span class="wordwrap selectable">565230x426x1</span>
                    </li>
                <li>
                    <h5 class="inline">Channel Point</h5>
                    <span class="wordwrap selectable">8acf14282735576ad55da00e8015aac5c5d84666c9d6343210d47b0f71783575:1</span>
                        <a rel="nofollow noreferrer noopener" target="_blank" href="https://blockstream.info/tx/8acf14282735576ad55da00e8015aac5c5d84666c9d6343210d47b0f71783575">[block explorer]</a>
                </li>

                <li>
                    <h5 class="inline">Capacity</h5>
                        <span class="m-r">0.00148458 BTC</span>
                        <span class="m-r">148,458 sat</span>
                        <span class="m-r">(0.000180%)</span>
                            <span>$13.63</span>
                            <a role="button" data-toggle="collapse" href="#currencyRates621476957395746817" class="expandDetailsIcon"><span class="icon icon-chevron-down"></span></a>
                            <div id="currencyRates621476957395746817" class="collapse alert alert-info expandDetails">
                                
<dl>
    <dt>USD</dt>
    <dd>13.63</dd>
    <dt>EUR</dt>
    <dd>12.24</dd>
    <dt>GBP</dt>
    <dd>10.52</dd>
    <dt>JPY</dt>
    <dd>1,471.79</dd>
    <dt>CNY</dt>
    <dd>95.93</dd>
    <dt>HKD</dt>
    <dd>106.81</dd>
    <dt>RUB</dt>
    <dd>871.73</dd>
    <dt>KRW</dt>
    <dd>15,889.37</dd>
    <dt>SGD</dt>
    <dd>18.51</dd>
    <dt>TWD</dt>
    <dd>415.29</dd>
    <dt>INR</dt>
    <dd>966.25</dd>
    <dt>BRL</dt>
    <dd>54.75</dd>
    <dt>AUD</dt>
    <dd>19.77</dd>
    <dt>CAD</dt>
    <dd>17.94</dd>
    <dt>CHF</dt>
    <dd>13.45</dd>
</dl>

                            </div>
                </li>
                <li>
                        <h5 class="inline">Last Update</h5>
                        <span class="m-r">22 minutes ago</span>
                    <h5 class="inline">First Seen</h5>
                    <span class="m-r">Friday, March 1, 2019</span>
                    <h5 class="inline">Age</h5>
                    <span>8 months</span>
                </li>
                <li>
                    <hr>
                    <div>
                        <h5 class="wordwrap">
                                Node 1 [this node]: 026c7d28784791a4b31a64eb34d9ab01552055b795919165e6ae886de637632efb                        </h5>
                    </div>
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                    <th class="col-md-3">Alias</th>
                                    <th>Capacity</th>
                                <th>Time Lock Delta</th>
                                <th>Min HTLC</th>
                                <th>Base Fee</th>
                                <th>Fee Rate</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                    <td class="wordwrap">
                                        <strong>
WalletOfSatoshi.com_OLD                                        </strong>
                                            <div class="small">
                                                (Sydney, NSW, Australia)
                                            </div>
                                    </td>
                                    <td>
                                        <span>7.93073502 BTC</span>
                                            <span class="small">$72,803.35</span>
                                            <a role="button" data-toggle="collapse" href="#currencyRates621476957395746817026c7d28784791a4b31a64eb34d9ab01552055b795919165e6ae886de637632efb" class="expandDetailsIcon"><span class="icon icon-chevron-down"></span></a>
                                            <div id="currencyRates621476957395746817026c7d28784791a4b31a64eb34d9ab01552055b795919165e6ae886de637632efb" class="collapse alert alert-info expandDetails">
                                                
<dl>
    <dt>USD</dt>
    <dd>72,803.35</dd>
    <dt>EUR</dt>
    <dd>65,388.36</dd>
    <dt>GBP</dt>
    <dd>56,222.57</dd>
    <dt>JPY</dt>
    <dd>7,862,392.78</dd>
    <dt>CNY</dt>
    <dd>512,484.81</dd>
    <dt>HKD</dt>
    <dd>570,608.30</dd>
    <dt>RUB</dt>
    <dd>4,656,831.40</dd>
    <dt>KRW</dt>
    <dd>84,882,182.26</dd>
    <dt>SGD</dt>
    <dd>98,898.25</dd>
    <dt>TWD</dt>
    <dd>2,218,500.99</dd>
    <dt>INR</dt>
    <dd>5,161,759.73</dd>
    <dt>BRL</dt>
    <dd>292,480.27</dd>
    <dt>AUD</dt>
    <dd>105,586.87</dd>
    <dt>CAD</dt>
    <dd>95,862.52</dd>
    <dt>CHF</dt>
    <dd>71,862.21</dd>
</dl>

                                            </div>
                                        <div class="small">793,073,502 sat</div>
                                    </td>
                                <td>144</td>
                                <td>1,000</td>
                                <td>
                                    1.000 sat
                                        <div class="small">$0.000091799</div>
                                </td>
                                <td>
                                    0.000001 sat
                                        <div class="small">$0.000000000092</div>
                                </td>
                            </tr>

                        </tbody>
                    </table>
                </li>
                <li>
                    <div>
                        <h5 class="wordwrap">
<a href="/node/0308c6579e6596b4d5f3f247a8c37da072b11679f1fc67fe34ea7e8f83754e2b79">Node 2: 0308c6579e6596b4d5f3f247a8c37da072b11679f1fc67fe34ea7e8f83754e2b79</a>                        </h5>
                    </div>
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                    <th class="col-md-3">KingHeath</th>
                                    <th>Capacity</th>
                                <th>Time Lock Delta</th>
                                <th>Min HTLC</th>
                                <th>Base Fee</th>
                                <th>Fee Rate</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                    <td class="wordwrap">
                                        <strong>
<a href="/node/0308c6579e6596b4d5f3f247a8c37da072b11679f1fc67fe34ea7e8f83754e2b79">blockzilla.tech</a>                                        </strong>
                                            <div class="small">(Galway, C, Ireland)</div>
                                    </td>
                                    <td>
                                        <span>0.22037239 BTC</span>
                                            <span class="small">$2,023.00</span>
                                            <a role="button" data-toggle="collapse" href="#currencyRates6214769573957468170308c6579e6596b4d5f3f247a8c37da072b11679f1fc67fe34ea7e8f83754e2b79" class="expandDetailsIcon"><span class="icon icon-chevron-down"></span></a>
                                            <div id="currencyRates6214769573957468170308c6579e6596b4d5f3f247a8c37da072b11679f1fc67fe34ea7e8f83754e2b79" class="collapse alert alert-info expandDetails">
                                                
<dl>
    <dt>USD</dt>
    <dd>2,023.00</dd>
    <dt>EUR</dt>
    <dd>1,816.95</dd>
    <dt>GBP</dt>
    <dd>1,562.26</dd>
    <dt>JPY</dt>
    <dd>218,473.36</dd>
    <dt>CNY</dt>
    <dd>14,240.48</dd>
    <dt>HKD</dt>
    <dd>15,855.57</dd>
    <dt>RUB</dt>
    <dd>129,399.99</dd>
    <dt>KRW</dt>
    <dd>2,358,632.50</dd>
    <dt>SGD</dt>
    <dd>2,748.10</dd>
    <dt>TWD</dt>
    <dd>61,645.78</dd>
    <dt>INR</dt>
    <dd>143,430.50</dd>
    <dt>BRL</dt>
    <dd>8,127.19</dd>
    <dt>AUD</dt>
    <dd>2,933.96</dd>
    <dt>CAD</dt>
    <dd>2,663.74</dd>
    <dt>CHF</dt>
    <dd>1,996.84</dd>
</dl>

                                            </div>
                                        <div class="small">22,037,239 sat</div>
                                    </td>
                                <td>40</td>
                                <td>1,000</td>
                                <td>
                                    1.000 sat
                                        <div class="small">$0.000091799</div>
                                </td>
                                <td>
                                    0.002500 sat
                                        <div class="small">$0.000000229498</div>
                                </td>
                            </tr>

                        </tbody>
                    </table>
                </li>

            </ul>
        </div>
    </div>
    <div class="panel panel-default">
        <div class="panel-heading">
            <h3 class="panel-title">
                <span><a href="/channel/652300666403094528">Channel Id: 652300666403094528</a></span>
                <span class="pull-right">Active</span>
            </h3>
        </div>
        <div class="panel-body">
            <ul class="list-unstyled list-spaced">
                    <li>
                        <h5 class="inline">Short Channel Id</h5>
                        <span class="wordwrap selectable">593264x949x0</span>
                    </li>
                <li>
                    <h5 class="inline">Channel Point</h5>
                    <span class="wordwrap selectable">37c2a774dc1cca8394e4c9833f7e4d17ac2da56ee5151808d121b4247932ba9d:0</span>
                        <a rel="nofollow noreferrer noopener" target="_blank" href="https://blockstream.info/tx/37c2a774dc1cca8394e4c9833f7e4d17ac2da56ee5151808d121b4247932ba9d">[block explorer]</a>
                </li>

                <li>
                    <h5 class="inline">Capacity</h5>
                        <span class="m-r">0.01570697 BTC</span>
                        <span class="m-r">1,570,697 sat</span>
                        <span class="m-r">(0.001901%)</span>
                            <span>$144.19</span>
                            <a role="button" data-toggle="collapse" href="#currencyRates652300666403094528" class="expandDetailsIcon"><span class="icon icon-chevron-down"></span></a>
                            <div id="currencyRates652300666403094528" class="collapse alert alert-info expandDetails">
                                
<dl>
    <dt>USD</dt>
    <dd>144.19</dd>
    <dt>EUR</dt>
    <dd>129.50</dd>
    <dt>GBP</dt>
    <dd>111.35</dd>
    <dt>JPY</dt>
    <dd>15,571.62</dd>
    <dt>CNY</dt>
    <dd>1,014.99</dd>
    <dt>HKD</dt>
    <dd>1,130.10</dd>
    <dt>RUB</dt>
    <dd>9,222.94</dd>
    <dt>KRW</dt>
    <dd>168,110.76</dd>
    <dt>SGD</dt>
    <dd>195.87</dd>
    <dt>TWD</dt>
    <dd>4,393.78</dd>
    <dt>INR</dt>
    <dd>10,222.96</dd>
    <dt>BRL</dt>
    <dd>579.26</dd>
    <dt>AUD</dt>
    <dd>209.12</dd>
    <dt>CAD</dt>
    <dd>189.86</dd>
    <dt>CHF</dt>
    <dd>142.32</dd>
</dl>

                            </div>
                </li>
                <li>
                        <h5 class="inline">Last Update</h5>
                        <span class="m-r">34 minutes ago</span>
                    <h5 class="inline">First Seen</h5>
                    <span class="m-r">Wednesday, September 4, 2019</span>
                    <h5 class="inline">Age</h5>
                    <span>a month</span>
                </li>
                <li>
                    <hr>
                    <div>
                        <h5 class="wordwrap">
<a href="/node/020daf147fdf0e8dd03258802feff62079fa43ab90d9e1ff8c1f5d598a87d4db3a">Node 1: 020daf147fdf0e8dd03258802feff62079fa43ab90d9e1ff8c1f5d598a87d4db3a</a>                        </h5>
                    </div>
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                    <th class="col-md-3">Alias</th>
                                    <th>Capacity</th>
                                <th>Time Lock Delta</th>
                                <th>Min HTLC</th>
                                <th>Base Fee</th>
                                <th>Fee Rate</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                    <td class="wordwrap">
                                        <strong>
<a href="/node/020daf147fdf0e8dd03258802feff62079fa43ab90d9e1ff8c1f5d598a87d4db3a">Germany-24-365</a>                                        </strong>
                                            <div class="small">
                                                (Nürnberg, BY, Germany)
                                            </div>
                                    </td>
                                    <td>
                                        <span>0.39698527 BTC</span>
                                            <span class="small">$3,644.29</span>
                                            <a role="button" data-toggle="collapse" href="#currencyRates652300666403094528020daf147fdf0e8dd03258802feff62079fa43ab90d9e1ff8c1f5d598a87d4db3a" class="expandDetailsIcon"><span class="icon icon-chevron-down"></span></a>
                                            <div id="currencyRates652300666403094528020daf147fdf0e8dd03258802feff62079fa43ab90d9e1ff8c1f5d598a87d4db3a" class="collapse alert alert-info expandDetails">
                                                
<dl>
    <dt>USD</dt>
    <dd>3,644.29</dd>
    <dt>EUR</dt>
    <dd>3,273.12</dd>
    <dt>GBP</dt>
    <dd>2,814.31</dd>
    <dt>JPY</dt>
    <dd>393,564.29</dd>
    <dt>CNY</dt>
    <dd>25,653.22</dd>
    <dt>HKD</dt>
    <dd>28,562.69</dd>
    <dt>RUB</dt>
    <dd>233,104.94</dd>
    <dt>KRW</dt>
    <dd>4,248,909.59</dd>
    <dt>SGD</dt>
    <dd>4,950.51</dd>
    <dt>TWD</dt>
    <dd>111,050.52</dd>
    <dt>INR</dt>
    <dd>258,379.91</dd>
    <dt>BRL</dt>
    <dd>14,640.55</dd>
    <dt>AUD</dt>
    <dd>5,285.32</dd>
    <dt>CAD</dt>
    <dd>4,798.55</dd>
    <dt>CHF</dt>
    <dd>3,597.17</dd>
</dl>

                                            </div>
                                        <div class="small">39,698,527 sat</div>
                                    </td>
                                <td>144</td>
                                <td>1,000</td>
                                <td>
                                    0.000 sat
                                        <div class="small">$0.000000000</div>
                                </td>
                                <td>
                                    0.000000 sat
                                        <div class="small">$0.000000000000</div>
                                </td>
                            </tr>

                        </tbody>
                    </table>
                </li>
                <li>
                    <div>
                        <h5 class="wordwrap">
                                Node 2 [this node]: 026c7d28784791a4b31a64eb34d9ab01552055b795919165e6ae886de637632efb                        </h5>
                    </div>
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                    <th class="col-md-3">Alias</th>
                                    <th>Capacity</th>
                                <th>Time Lock Delta</th>
                                <th>Min HTLC</th>
                                <th>Base Fee</th>
                                <th>Fee Rate</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                    <td class="wordwrap">
                                        <strong>
WalletOfSatoshi.com_COINBANK1SATOSHIBEACONS                                      </strong>
                                            <div class="small">(Sydney, NSW, Australia)</div>
                                    </td>
                                    <td>
                                        <span>7.93073502 BTC</span>
                                            <span class="small">$72,803.35</span>
                                            <a role="button" data-toggle="collapse" href="#currencyRates652300666403094528026c7d28784791a4b31a64eb34d9ab01552055b795919165e6ae886de637632efb" class="expandDetailsIcon"><span class="icon icon-chevron-down"></span></a>
                                            <div id="currencyRates652300666403094528026c7d28784791a4b31a64eb34d9ab01552055b795919165e6ae886de637632efb" class="collapse alert alert-info expandDetails">
                                                
<dl>
    <dt>USD</dt>
    <dd>72,803.35</dd>
    <dt>EUR</dt>
    <dd>65,388.36</dd>
    <dt>GBP</dt>
    <dd>56,222.57</dd>
    <dt>JPY</dt>
    <dd>7,862,392.78</dd>
    <dt>CNY</dt>
    <dd>512,484.81</dd>
    <dt>HKD</dt>
    <dd>570,608.30</dd>
    <dt>RUB</dt>
    <dd>4,656,831.40</dd>
    <dt>KRW</dt>
    <dd>84,882,182.26</dd>
    <dt>SGD</dt>
    <dd>98,898.25</dd>
    <dt>TWD</dt>
    <dd>2,218,500.99</dd>
    <dt>INR</dt>
    <dd>5,161,759.73</dd>
    <dt>BRL</dt>
    <dd>292,480.27</dd>
    <dt>AUD</dt>
    <dd>105,586.87</dd>
    <dt>CAD</dt>
    <dd>95,862.52</dd>
    <dt>CHF</dt>
    <dd>71,862.21</dd>
</dl>

                                            </div>
                                        <div class="small">793,073,502 sat</div>
                                    </td>
                                <td>40</td>
                                <td>1,000</td>
                                <td>
                                    1.000 sat
                                        <div class="small">$0.000091799</div>
                                </td>
                                <td>
                                    0.000001 sat
                                        <div class="small">$0.000000000092</div>
                                </td>
                            </tr>

                        </tbody>
                    </table>
                </li>

            </ul>
        </div>
    </div>
    <div class="panel panel-default">
        <div class="panel-heading">
            <h3 class="panel-title">
                <span><a href="/channel/638370953691791361">Channel Id: 638370953691791361</a></span>
                <span class="pull-right">Active</span>
            </h3>
        </div>
        <div class="panel-body">
            <ul class="list-unstyled list-spaced">
                    <li>
                        <h5 class="inline">Short Channel Id</h5>
                        <span class="wordwrap selectable">580595x2490x1</span>
                    </li>
                <li>
                    <h5 class="inline">Channel Point</h5>
                    <span class="wordwrap selectable">c428270d3a5cf78b1c165dc7a460718898e3cb6d790eebde59aa8c1e5ab4f6ee:1</span>
                        <a rel="nofollow noreferrer noopener" target="_blank" href="https://blockstream.info/tx/c428270d3a5cf78b1c165dc7a460718898e3cb6d790eebde59aa8c1e5ab4f6ee">[block explorer]</a>
                </li>

                <li>
                    <h5 class="inline">Capacity</h5>
                        <span class="m-r">0.16700000 BTC</span>
                        <span class="m-r">16,700,000 sat</span>
                        <span class="m-r">(0.020212%)</span>
                            <span>$1,533.04</span>
                            <a role="send_button" data-toggle="collapse" href="#currencyRates638370953691791361" class="expandDetailsIcon"><span class="icon icon-chevron-down"></span></a>
                            <div id="currencyRates638370953691791361" class="collapse alert alert-info expandDetails">
                                
<dl>
    <dt>USD</dt>
    <dd>1,533.04</dd>
    <dt>EUR</dt>
    <dd>1,376.90</dd>
    <dt>GBP</dt>
    <dd>1,183.90</dd>
    <dt>JPY</dt>
    <dd>165,560.90</dd>
    <dt>CNY</dt>
    <dd>10,791.56</dd>
    <dt>HKD</dt>
    <dd>12,015.48</dd>
    <dt>RUB</dt>
    <dd>98,060.37</dd>
    <dt>KRW</dt>
    <dd>1,787,391.01</dd>
    <dt>SGD</dt>
    <dd>2,082.53</dd>
    <dt>TWD</dt>
    <dd>46,715.68</dd>
    <dt>INR</dt>
    <dd>108,692.81</dd>
    <dt>BRL</dt>
    <dd>6,158.85</dd>
    <dt>AUD</dt>
    <dd>2,223.38</dd>
    <dt>CAD</dt>
    <dd>2,018.61</dd>
    <dt>CHF</dt>
    <dd>1,513.23</dd>
</dl>

                            </div>
                </li>
                <li>
                        <h5 class="inline">Last Update</h5>
                        <span class="m-r">an hour ago</span>
                    <h5 class="inline">First Seen</h5>
                    <span class="m-r">Friday, June 14, 2019</span>
                    <h5 class="inline">Age</h5>
                    <span>4 months</span>
                </li>
                <li>
                    <hr>
                    <div>
                        <h5 class="wordwrap">
                                Node 1 [this node]: 026c7d28784791a4b31a64eb34d9ab01552055b795919165e6ae886de637632efb                        </h5>
                    </div>
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                    <th class="col-md-3">Alias</th>
                                    <th>Capacity</th>
                                <th>Time Lock Delta</th>
                                <th>Min HTLC</th>
                                <th>Base Fee</th>
                                <th>Fee Rate</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                    <td class="wordwrap">
                                        <strong>
WalletOfSatoshi.com_COINBANK1SATOSHIBEACONS                                        </strong>
                                            <div class="small">
                                                (Sydney, NSW, Australia)
                                            </div>
                                    </td>
                                    <td>
                                        <span>7.93073502 BTC</span>
                                            <span class="small">$72,803.35</span>
                                            <a role="button" data-toggle="collapse" href="#currencyRates638370953691791361026c7d28784791a4b31a64eb34d9ab01552055b795919165e6ae886de637632efb" class="expandDetailsIcon"><span class="icon icon-chevron-down"></span></a>
                                            <div id="currencyRates638370953691791361026c7d28784791a4b31a64eb34d9ab01552055b795919165e6ae886de637632efb" class="collapse alert alert-info expandDetails">
                                                
<dl>
    <dt>USD</dt>
    <dd>72,803.35</dd>
    <dt>EUR</dt>
    <dd>65,388.36</dd>
    <dt>GBP</dt>
    <dd>56,222.57</dd>
    <dt>JPY</dt>
    <dd>7,862,392.78</dd>
    <dt>CNY</dt>
    <dd>512,484.81</dd>
    <dt>HKD</dt>
    <dd>570,608.30</dd>
    <dt>RUB</dt>
    <dd>4,656,831.40</dd>
    <dt>KRW</dt>
    <dd>84,882,182.26</dd>
    <dt>SGD</dt>
    <dd>98,898.25</dd>
    <dt>TWD</dt>
    <dd>2,218,500.99</dd>
    <dt>INR</dt>
    <dd>5,161,759.73</dd>
    <dt>BRL</dt>
    <dd>292,480.27</dd>
    <dt>AUD</dt>
    <dd>105,586.87</dd>
    <dt>CAD</dt>
    <dd>95,862.52</dd>
    <dt>CHF</dt>
    <dd>71,862.21</dd>
</dl>

                                            </div>
                                        <div class="small">793,073,502 sat</div>
                                    </td>
                                <td>144</td>
                                <td>1</td>
                                <td>
                                    1.000 sat
                                        <div class="small">$0.000091799</div>
                                </td>
                                <td>
                                    0.000001 sat
                                        <div class="small">$0.000000000092</div>
                                </td>
                            </tr>

                        </tbody>
                    </table>
                </li>
                <li>
                    <div>
                        <h5 class="wordwrap">
<a href="/node/03864ef025fde8fb587d989186ce6a4a186895ee44a926bfc370e2c366597a3f8f">Node 2: 03864ef025fde8fb587d989186ce6a4a186895ee44a926bfc370e2c366597a3f8f</a>                        </h5>
                    </div>
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                    <th class="col-md-3">Alias</th>
                                    <th>Capacity</th>
                                <th>Time Lock Delta</th>
                                <th>Min HTLC</th>
                                <th>Base Fee</th>
                                <th>Fee Rate</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                    <td class="wordwrap">
                                        <strong>
<a href="/node/03864ef025fde8fb587d989186ce6a4a186895ee44a926bfc370e2c366597a3f8f">ACINQ</a>                                        </strong>
                                            <div class="small">(Ashburn, VA, United States)</div>
                                    </td>
                                    <td>
                                        <span>51.77084192 BTC</span>
                                            <span class="small">$475,251.15</span>
                                            <a role="button" data-toggle="collapse" href="#currencyRates63837095369179136103864ef025fde8fb587d989186ce6a4a186895ee44a926bfc370e2c366597a3f8f" class="expandDetailsIcon"><span class="icon icon-chevron-down"></span></a>
                                            <div id="currencyRates63837095369179136103864ef025fde8fb587d989186ce6a4a186895ee44a926bfc370e2c366597a3f8f" class="collapse alert alert-info expandDetails">
                                                
<dl>
    <dt>USD</dt>
    <dd>475,251.15</dd>
    <dt>EUR</dt>
    <dd>426,846.97</dd>
    <dt>GBP</dt>
    <dd>367,013.85</dd>
    <dt>JPY</dt>
    <dd>51,324,712.38</dd>
    <dt>CNY</dt>
    <dd>3,345,436.46</dd>
    <dt>HKD</dt>
    <dd>3,724,859.27</dd>
    <dt>RUB</dt>
    <dd>30,399,210.40</dd>
    <dt>KRW</dt>
    <dd>554,100,222.58</dd>
    <dt>SGD</dt>
    <dd>645,595.34</dd>
    <dt>TWD</dt>
    <dd>14,482,095.76</dd>
    <dt>INR</dt>
    <dd>33,695,319.08</dd>
    <dt>BRL</dt>
    <dd>1,909,274.48</dd>
    <dt>AUD</dt>
    <dd>689,257.83</dd>
    <dt>CAD</dt>
    <dd>625,778.50</dd>
    <dt>CHF</dt>
    <dd>469,107.51</dd>
</dl>

                                            </div>
                                        <div class="small">5,177,084,192 sat</div>
                                    </td>
                                <td>144</td>
                                <td>1,000</td>
                                <td>
                                    0.000 sat
                                        <div class="small">$0.000000000</div>
                                </td>
                                <td>
                                    0.000000 sat
                                        <div class="small">$0.000000000000</div>
                                </td>
                            </tr>

                        </tbody>
                    </table>
                </li>

            </ul>
        </div>
    </div>
    <div class="panel panel-default">
        <div class="panel-heading">
            <h3 class="panel-title">
                <span><a href="/channel/629459411924025345">Channel Id: 629459411924025345</a></span>
                <span class="pull-right">Active</span>
            </h3>
        </div>
        <div class="panel-body">
            <ul class="list-unstyled list-spaced">
                    <li>
                        <h5 class="inline">Short Channel Id</h5>
                        <span class="wordwrap selectable">572490x2114x1</span>
                    </li>
                <li>
                    <h5 class="inline">Channel Point</h5>
                    <span class="wordwrap selectable">7850ebf174a9281b3d03c603f2246339905dc15f920fbe65ff67abbcc4c55bc8:1</span>
                        <a rel="nofollow noreferrer noopener" target="_blank" href="https://blockstream.info/tx/7850ebf174a9281b3d03c603f2246339905dc15f920fbe65ff67abbcc4c55bc8">[block explorer]</a>
                </li>

                <li>
                    <h5 class="inline">Capacity</h5>
                        <span class="m-r">0.00200000 BTC</span>
                        <span class="m-r">200,000 sat</span>
                        <span class="m-r">(0.000242%)</span>
                            <span>$18.36</span>
                            <a role="button" data-toggle="collapse" href="#currencyRates629459411924025345" class="expandDetailsIcon"><span class="icon icon-chevron-down"></span></a>
                            <div id="currencyRates629459411924025345" class="collapse alert alert-info expandDetails">
                                
<dl>
    <dt>USD</dt>
    <dd>18.36</dd>
    <dt>EUR</dt>
    <dd>16.49</dd>
    <dt>GBP</dt>
    <dd>14.18</dd>
    <dt>JPY</dt>
    <dd>1,982.77</dd>
    <dt>CNY</dt>
    <dd>129.24</dd>
    <dt>HKD</dt>
    <dd>143.90</dd>
    <dt>RUB</dt>
    <dd>1,174.38</dd>
    <dt>KRW</dt>
    <dd>21,405.88</dd>
    <dt>SGD</dt>
    <dd>24.94</dd>
    <dt>TWD</dt>
    <dd>559.47</dd>
    <dt>INR</dt>
    <dd>1,301.71</dd>
    <dt>BRL</dt>
    <dd>73.76</dd>
    <dt>AUD</dt>
    <dd>26.63</dd>
    <dt>CAD</dt>
    <dd>24.17</dd>
    <dt>CHF</dt>
    <dd>18.12</dd>
</dl>

                            </div>
                </li>
                <li>
                        <h5 class="inline">Last Update</h5>
                        <span class="m-r">an hour ago</span>
                    <h5 class="inline">First Seen</h5>
                    <span class="m-r">Saturday, April 20, 2019</span>
                    <h5 class="inline">Age</h5>
                    <span>6 months</span>
                </li>
                <li>
                    <hr>
                    <div>
                        <h5 class="wordwrap">
<a href="/node/0246c46c4ca10abdc106c6a8f3996aa11a60ee0ec8c31ec8ef0ace4d5b63dff83a">Node 1: 0246c46c4ca10abdc106c6a8f3996aa11a60ee0ec8c31ec8ef0ace4d5b63dff83a</a>                        </h5>
                    </div>
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                    <th class="col-md-3">Alias</th>
                                    <th>Capacity</th>
                                <th>Time Lock Delta</th>
                                <th>Min HTLC</th>
                                <th>Base Fee</th>
                                <th>Fee Rate</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                    <td class="wordwrap">
                                        <strong>
<a href="/node/0246c46c4ca10abdc106c6a8f3996aa11a60ee0ec8c31ec8ef0ace4d5b63dff83a">bitcoindiscovery.org</a>                                        </strong>
                                    </td>
                                    <td>
                                        <span>0.05431228 BTC</span>
                                            <span class="small">$498.58</span>
                                            <a role="button" data-toggle="collapse" href="#currencyRates6294594119240253450246c46c4ca10abdc106c6a8f3996aa11a60ee0ec8c31ec8ef0ace4d5b63dff83a" class="expandDetailsIcon"><span class="icon icon-chevron-down"></span></a>
                                            <div id="currencyRates6294594119240253450246c46c4ca10abdc106c6a8f3996aa11a60ee0ec8c31ec8ef0ace4d5b63dff83a" class="collapse alert alert-info expandDetails">
                                                
<dl>
    <dt>USD</dt>
    <dd>498.58</dd>
    <dt>EUR</dt>
    <dd>447.80</dd>
    <dt>GBP</dt>
    <dd>385.03</dd>
    <dt>JPY</dt>
    <dd>53,844.25</dd>
    <dt>CNY</dt>
    <dd>3,509.66</dd>
    <dt>HKD</dt>
    <dd>3,907.71</dd>
    <dt>RUB</dt>
    <dd>31,891.51</dd>
    <dt>KRW</dt>
    <dd>581,301.08</dd>
    <dt>SGD</dt>
    <dd>677.29</dd>
    <dt>TWD</dt>
    <dd>15,193.02</dd>
    <dt>INR</dt>
    <dd>35,349.43</dd>
    <dt>BRL</dt>
    <dd>2,003.00</dd>
    <dt>AUD</dt>
    <dd>723.09</dd>
    <dt>CAD</dt>
    <dd>656.50</dd>
    <dt>CHF</dt>
    <dd>492.14</dd>
</dl>

                                            </div>
                                        <div class="small">5,431,228 sat</div>
                                    </td>
                                <td>144</td>
                                <td>1,000</td>
                                <td>
                                    1.000 sat
                                        <div class="small">$0.000091799</div>
                                </td>
                                <td>
                                    0.000001 sat
                                        <div class="small">$0.000000000092</div>
                                </td>
                            </tr>

                        </tbody>
                    </table>
                </li>
                <li>
                    <div>
                        <h5 class="wordwrap">
                                Node 2 [this node]: 026c7d28784791a4b31a64eb34d9ab01552055b795919165e6ae886de637632efb                        </h5>
                    </div>
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                    <th class="col-md-3">Alias</th>
                                    <th>Capacity</th>
                                <th>Time Lock Delta</th>
                                <th>Min HTLC</th>
                                <th>Base Fee</th>
                                <th>Fee Rate</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                    <td class="wordwrap">
                                        <strong>
WalletOfSatoshi.com_COINBANK1SATOSHIBEACONS                                      </strong>
                                            <div class="small">(Sydney, NSW, Australia)</div>
                                    </td>
                                    <td>
                                        <span>7.93073502 BTC</span>
                                            <span class="small">$72,803.35</span>
                                            <a role="button" data-toggle="collapse" href="#currencyRates629459411924025345026c7d28784791a4b31a64eb34d9ab01552055b795919165e6ae886de637632efb" class="expandDetailsIcon"><span class="icon icon-chevron-down"></span></a>
                                            <div id="currencyRates629459411924025345026c7d28784791a4b31a64eb34d9ab01552055b795919165e6ae886de637632efb" class="collapse alert alert-info expandDetails">
                                                
<dl>
    <dt>USD</dt>
    <dd>72,803.35</dd>
    <dt>EUR</dt>
    <dd>65,388.36</dd>
    <dt>GBP</dt>
    <dd>56,222.57</dd>
    <dt>JPY</dt>
    <dd>7,862,392.78</dd>
    <dt>CNY</dt>
    <dd>512,484.81</dd>
    <dt>HKD</dt>
    <dd>570,608.30</dd>
    <dt>RUB</dt>
    <dd>4,656,831.40</dd>
    <dt>KRW</dt>
    <dd>84,882,182.26</dd>
    <dt>SGD</dt>
    <dd>98,898.25</dd>
    <dt>TWD</dt>
    <dd>2,218,500.99</dd>
    <dt>INR</dt>
    <dd>5,161,759.73</dd>
    <dt>BRL</dt>
    <dd>292,480.27</dd>
    <dt>AUD</dt>
    <dd>105,586.87</dd>
    <dt>CAD</dt>
    <dd>95,862.52</dd>
    <dt>CHF</dt>
    <dd>71,862.21</dd>
</dl>

                                            </div>
                                        <div class="small">793,073,502 sat</div>
                                    </td>
                                <td>144</td>
                                <td>1,000</td>
                                <td>
                                    1.000 sat
                                        <div class="small">$0.000091799</div>
                                </td>
                                <td>
                                    0.000001 sat
                                        <div class="small">$0.000000000092</div>
                                </td>
                            </tr>

                        </tbody>
                    </table>
                </li>

            </ul>
        </div>
    </div>
    <div class="panel panel-default">
        <div class="panel-heading">
            <h3 class="panel-title">
                <span><a href="/channel/655451866676985856">Channel Id: 655451866676985856</a></span>
                <span class="pull-right">Active</span>
            </h3>
        </div>
        <div class="panel-body">
            <ul class="list-unstyled list-spaced">
                    <li>
                        <h5 class="inline">Short Channel Id</h5>
                        <span class="wordwrap selectable">596130x166x0</span>
                    </li>
                <li>
                    <h5 class="inline">Channel Point</h5>
                    <span class="wordwrap selectable">3f4244a1f7f3c00ed460568e5abb6a6ed88118a7894e3aef2cd86797400919b8:0</span>
                        <a rel="nofollow noreferrer noopener" target="_blank" href="https://blockstream.info/tx/3f4244a1f7f3c00ed460568e5abb6a6ed88118a7894e3aef2cd86797400919b8">[block explorer]</a>
                </li>

                <li>
                    <h5 class="inline">Capacity</h5>
                        <span class="m-r">0.00022935 BTC</span>
                        <span class="m-r">22,935 sat</span>
                        <span class="m-r">(0.000028%)</span>
                            <span>$2.11</span>
                            <a role="button" data-toggle="collapse" href="#currencyRates655451866676985856" class="expandDetailsIcon"><span class="icon icon-chevron-down"></span></a>
                            <div id="currencyRates655451866676985856" class="collapse alert alert-info expandDetails">
                                
<dl>
    <dt>USD</dt>
    <dd>2.11</dd>
    <dt>EUR</dt>
    <dd>1.89</dd>
    <dt>GBP</dt>
    <dd>1.63</dd>
    <dt>JPY</dt>
    <dd>227.37</dd>
    <dt>CNY</dt>
    <dd>14.82</dd>
    <dt>HKD</dt>
    <dd>16.50</dd>
    <dt>RUB</dt>
    <dd>134.67</dd>
    <dt>KRW</dt>
    <dd>2,454.72</dd>
    <dt>SGD</dt>
    <dd>2.86</dd>
    <dt>TWD</dt>
    <dd>64.16</dd>
    <dt>INR</dt>
    <dd>149.27</dd>
    <dt>BRL</dt>
    <dd>8.46</dd>
    <dt>AUD</dt>
    <dd>3.05</dd>
    <dt>CAD</dt>
    <dd>2.77</dd>
    <dt>CHF</dt>
    <dd>2.08</dd>
</dl>

                            </div>
                </li>
                <li>
                        <h5 class="inline">Last Update</h5>
                        <span class="m-r">an hour ago</span>
                    <h5 class="inline">First Seen</h5>
                    <span class="m-r">Sunday, September 22, 2019</span>
                    <h5 class="inline">Age</h5>
                    <span>a month</span>
                </li>
                <li>
                    <hr>
                    <div>
                        <h5 class="wordwrap">
                                Node 1 [this node]: 026c7d28784791a4b31a64eb34d9ab01552055b795919165e6ae886de637632efb                        </h5>
                    </div>
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                    <th class="col-md-3">Alias</th>
                                    <th>Capacity</th>
                                <th>Time Lock Delta</th>
                                <th>Min HTLC</th>
                                <th>Base Fee</th>
                                <th>Fee Rate</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                    <td class="wordwrap">
                                        <strong>
WalletOfSatoshi.com_OLD                                        </strong>
                                            <div class="small">
                                                (Sydney, NSW, Australia)
                                            </div>
                                    </td>
                                    <td>
                                        <span>7.93073502 BTC</span>
                                            <span class="small">$72,803.35</span>
                                            <a role="button" data-toggle="collapse" href="#currencyRates655451866676985856026c7d28784791a4b31a64eb34d9ab01552055b795919165e6ae886de637632efb" class="expandDetailsIcon"><span class="icon icon-chevron-down"></span></a>
                                            <div id="currencyRates655451866676985856026c7d28784791a4b31a64eb34d9ab01552055b795919165e6ae886de637632efb" class="collapse alert alert-info expandDetails">
                                                
<dl>
    <dt>USD</dt>
    <dd>72,803.35</dd>
    <dt>EUR</dt>
    <dd>65,388.36</dd>
    <dt>GBP</dt>
    <dd>56,222.57</dd>
    <dt>JPY</dt>
    <dd>7,862,392.78</dd>
    <dt>CNY</dt>
    <dd>512,484.81</dd>
    <dt>HKD</dt>
    <dd>570,608.30</dd>
    <dt>RUB</dt>
    <dd>4,656,831.40</dd>
    <dt>KRW</dt>
    <dd>84,882,182.26</dd>
    <dt>SGD</dt>
    <dd>98,898.25</dd>
    <dt>TWD</dt>
    <dd>2,218,500.99</dd>
    <dt>INR</dt>
    <dd>5,161,759.73</dd>
    <dt>BRL</dt>
    <dd>292,480.27</dd>
    <dt>AUD</dt>
    <dd>105,586.87</dd>
    <dt>CAD</dt>
    <dd>95,862.52</dd>
    <dt>CHF</dt>
    <dd>71,862.21</dd>
</dl>

                                            </div>
                                        <div class="small">793,073,502 sat</div>
                                    </td>
                                <td>40</td>
                                <td>1,000</td>
                                <td>
                                    1.000 sat
                                        <div class="small">$0.000091799</div>
                                </td>
                                <td>
                                    0.000001 sat
                                        <div class="small">$0.000000000092</div>
                                </td>
                            </tr>

                        </tbody>
                    </table>
                </li>
                <li>
                    <div>
                        <h5 class="wordwrap">
<a href="/node/0299acd52299f3f1df8f5e65d3aa06f2919c43afbd3765c84a311bbc25f3832906">Node 2: 0299acd52299f3f1df8f5e65d3aa06f2919c43afbd3765c84a311bbc25f3832906</a>                        </h5>
                    </div>
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                    <th class="col-md-3">Alias</th>
                                    <th>Capacity</th>
                                <th>Time Lock Delta</th>
                                <th>Min HTLC</th>
                                <th>Base Fee</th>
                                <th>Fee Rate</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                    <td class="wordwrap">
                                        <strong>
<a href="/node/0299acd52299f3f1df8f5e65d3aa06f2919c43afbd3765c84a311bbc25f3832906">CasaDelReyMoro</a>                                        </strong>
                                    </td>
                                    <td>
                                        <span>0.00526799 BTC</span>
                                            <span class="small">$48.36</span>
                                            <a role="button" data-toggle="collapse" href="#currencyRates6554518666769858560299acd52299f3f1df8f5e65d3aa06f2919c43afbd3765c84a311bbc25f3832906" class="expandDetailsIcon"><span class="icon icon-chevron-down"></span></a>
                                            <div id="currencyRates6554518666769858560299acd52299f3f1df8f5e65d3aa06f2919c43afbd3765c84a311bbc25f3832906" class="collapse alert alert-info expandDetails">
                                                
<dl>
    <dt>USD</dt>
    <dd>48.36</dd>
    <dt>EUR</dt>
    <dd>43.43</dd>
    <dt>GBP</dt>
    <dd>37.35</dd>
    <dt>JPY</dt>
    <dd>5,222.59</dd>
    <dt>CNY</dt>
    <dd>340.42</dd>
    <dt>HKD</dt>
    <dd>379.03</dd>
    <dt>RUB</dt>
    <dd>3,093.30</dd>
    <dt>KRW</dt>
    <dd>56,382.98</dd>
    <dt>SGD</dt>
    <dd>65.69</dd>
    <dt>TWD</dt>
    <dd>1,473.64</dd>
    <dt>INR</dt>
    <dd>3,428.70</dd>
    <dt>BRL</dt>
    <dd>194.28</dd>
    <dt>AUD</dt>
    <dd>70.14</dd>
    <dt>CAD</dt>
    <dd>63.68</dd>
    <dt>CHF</dt>
    <dd>47.73</dd>
</dl>

                                            </div>
                                        <div class="small">526,799 sat</div>
                                    </td>
                                <td>40</td>
                                <td>1,000</td>
                                <td>
                                    1.000 sat
                                        <div class="small">$0.000091799</div>
                                </td>
                                <td>
                                    0.000001 sat
                                        <div class="small">$0.000000000092</div>
                                </td>
                            </tr>

                        </tbody>
                    </table>
                </li>

            </ul>
        </div>
    </div>
    <div class="panel panel-default">
        <div class="panel-heading">
            <h3 class="panel-title">
                <span><a href="/channel/635115299715547136">Channel Id: 635115299715547136</a></span>
                <span class="pull-right">Active</span>
            </h3>
        </div>
        <div class="panel-body">
            <ul class="list-unstyled list-spaced">
                    <li>
                        <h5 class="inline">Short Channel Id</h5>
                        <span class="wordwrap selectable">577634x1782x0</span>
                    </li>
                <li>
                    <h5 class="inline">Channel Point</h5>
                    <span class="wordwrap selectable">647f195679d39cccdebb7c2bc42d768a8e30655a521770b4b89acdb7b152a182:0</span>
                        <a rel="nofollow noreferrer noopener" target="_blank" href="https://blockstream.info/tx/647f195679d39cccdebb7c2bc42d768a8e30655a521770b4b89acdb7b152a182">[block explorer]</a>
                </li>

                <li>
                    <h5 class="inline">Capacity</h5>
                        <span class="m-r">0.16700000 BTC</span>
                        <span class="m-r">16,700,000 sat</span>
                        <span class="m-r">(0.020212%)</span>
                            <span>$1,533.04</span>
                            <a role="button" data-toggle="collapse" href="#currencyRates635115299715547136" class="expandDetailsIcon"><span class="icon icon-chevron-down"></span></a>
                            <div id="currencyRates635115299715547136" class="collapse alert alert-info expandDetails">
                                
<dl>
    <dt>USD</dt>
    <dd>1,533.04</dd>
    <dt>EUR</dt>
    <dd>1,376.90</dd>
    <dt>GBP</dt>
    <dd>1,183.90</dd>
    <dt>JPY</dt>
    <dd>165,560.90</dd>
    <dt>CNY</dt>
    <dd>10,791.56</dd>
    <dt>HKD</dt>
    <dd>12,015.48</dd>
    <dt>RUB</dt>
    <dd>98,060.37</dd>
    <dt>KRW</dt>
    <dd>1,787,391.01</dd>
    <dt>SGD</dt>
    <dd>2,082.53</dd>
    <dt>TWD</dt>
    <dd>46,715.68</dd>
    <dt>INR</dt>
    <dd>108,692.81</dd>
    <dt>BRL</dt>
    <dd>6,158.85</dd>
    <dt>AUD</dt>
    <dd>2,223.38</dd>
    <dt>CAD</dt>
    <dd>2,018.61</dd>
    <dt>CHF</dt>
    <dd>1,513.23</dd>
</dl>

                            </div>
                </li>
                <li>
                        <h5 class="inline">Last Update</h5>
                        <span class="m-r">an hour ago</span>
                    <h5 class="inline">First Seen</h5>
                    <span class="m-r">Saturday, May 25, 2019</span>
                    <h5 class="inline">Age</h5>
                    <span>5 months</span>
                </li>
                <li>
                    <hr>
                    <div>
                        <h5 class="wordwrap">
                                Node 1 [this node]: 026c7d28784791a4b31a64eb34d9ab01552055b795919165e6ae886de637632efb                        </h5>
                    </div>
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                    <th class="col-md-3">Alias</th>
                                    <th>Capacity</th>
                                <th>Time Lock Delta</th>
                                <th>Min HTLC</th>
                                <th>Base Fee</th>
                                <th>Fee Rate</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                    <td class="wordwrap">
                                        <strong>
WalletOfSatoshi.com_COINBANK1SATOSHIBEACONS                                        </strong>
                                            <div class="small">
                                                (Sydney, NSW, Australia)
                                            </div>
                                    </td>
                                    <td>
                                        <span>7.93073502 BTC</span>
                                            <span class="small">$72,803.35</span>
                                            <a role="button" data-toggle="collapse" href="#currencyRates635115299715547136026c7d28784791a4b31a64eb34d9ab01552055b795919165e6ae886de637632efb" class="expandDetailsIcon"><span class="icon icon-chevron-down"></span></a>
                                            <div id="currencyRates635115299715547136026c7d28784791a4b31a64eb34d9ab01552055b795919165e6ae886de637632efb" class="collapse alert alert-info expandDetails">
                                                
<dl>
    <dt>USD</dt>
    <dd>72,803.35</dd>
    <dt>EUR</dt>
    <dd>65,388.36</dd>
    <dt>GBP</dt>
    <dd>56,222.57</dd>
    <dt>JPY</dt>
    <dd>7,862,392.78</dd>
    <dt>CNY</dt>
    <dd>512,484.81</dd>
    <dt>HKD</dt>
    <dd>570,608.30</dd>
    <dt>RUB</dt>
    <dd>4,656,831.40</dd>
    <dt>KRW</dt>
    <dd>84,882,182.26</dd>
    <dt>SGD</dt>
    <dd>98,898.25</dd>
    <dt>TWD</dt>
    <dd>2,218,500.99</dd>
    <dt>INR</dt>
    <dd>5,161,759.73</dd>
    <dt>BRL</dt>
    <dd>292,480.27</dd>
    <dt>AUD</dt>
    <dd>105,586.87</dd>
    <dt>CAD</dt>
    <dd>95,862.52</dd>
    <dt>CHF</dt>
    <dd>71,862.21</dd>
</dl>

                                            </div>
                                        <div class="small">793,073,502 sat</div>
                                    </td>
                                <td>144</td>
                                <td>1</td>
                                <td>
                                    1.000 sat
                                        <div class="small">$0.000091799</div>
                                </td>
                                <td>
                                    0.000001 sat
                                        <div class="small">$0.000000000092</div>
                                </td>
                            </tr>

                        </tbody>
                    </table>
                </li>
                <li>
                    <div>
                        <h5 class="wordwrap">
<a href="/node/03864ef025fde8fb587d989186ce6a4a186895ee44a926bfc370e2c366597a3f8f">Node 2: 03864ef025fde8fb587d989186ce6a4a186895ee44a926bfc370e2c366597a3f8f</a>                        </h5>
                    </div>
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                    <th class="col-md-3">Alias</th>
                                    <th>Capacity</th>
                                <th>Time Lock Delta</th>
                                <th>Min HTLC</th>
                                <th>Base Fee</th>
                                <th>Fee Rate</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                    <td class="wordwrap">
                                        <strong>
<a href="/node/03864ef025fde8fb587d989186ce6a4a186895ee44a926bfc370e2c366597a3f8f">ACINQ</a>                                        </strong>
                                            <div class="small">(Ashburn, VA, United States)</div>
                                    </td>
                                    <td>
                                        <span>51.77084192 BTC</span>
                                            <span class="small">$475,251.15</span>
                                            <a role="button" data-toggle="collapse" href="#currencyRates63511529971554713603864ef025fde8fb587d989186ce6a4a186895ee44a926bfc370e2c366597a3f8f" class="expandDetailsIcon"><span class="icon icon-chevron-down"></span></a>
                                            <div id="currencyRates63511529971554713603864ef025fde8fb587d989186ce6a4a186895ee44a926bfc370e2c366597a3f8f" class="collapse alert alert-info expandDetails">
                                                
<dl>
    <dt>USD</dt>
    <dd>475,251.15</dd>
    <dt>EUR</dt>
    <dd>426,846.97</dd>
    <dt>GBP</dt>
    <dd>367,013.85</dd>
    <dt>JPY</dt>
    <dd>51,324,712.38</dd>
    <dt>CNY</dt>
    <dd>3,345,436.46</dd>
    <dt>HKD</dt>
    <dd>3,724,859.27</dd>
    <dt>RUB</dt>
    <dd>30,399,210.40</dd>
    <dt>KRW</dt>
    <dd>554,100,222.58</dd>
    <dt>SGD</dt>
    <dd>645,595.34</dd>
    <dt>TWD</dt>
    <dd>14,482,095.76</dd>
    <dt>INR</dt>
    <dd>33,695,319.08</dd>
    <dt>BRL</dt>
    <dd>1,909,274.48</dd>
    <dt>AUD</dt>
    <dd>689,257.83</dd>
    <dt>CAD</dt>
    <dd>625,778.50</dd>
    <dt>CHF</dt>
    <dd>469,107.51</dd>
</dl>

                                            </div>
                                        <div class="small">5,177,084,192 sat</div>
                                    </td>
                                <td>144</td>
                                <td>1,000</td>
                                <td>
                                    0.000 sat
                                        <div class="small">$0.000000000</div>
                                </td>
                                <td>
                                    0.000000 sat
                                        <div class="small">$0.000000000000</div>
                                </td>
                            </tr>

                        </tbody>
                    </table>
                </li>

            </ul>
        </div>
    </div>
    <div class="panel panel-default">
        <div class="panel-heading">
            <h3 class="panel-title">
                <span><a href="/channel/657177000553611265">Channel Id: 657177000553611265</a></span>
                <span class="pull-right">Active</span>
            </h3>
        </div>
        <div class="panel-body">
            <ul class="list-unstyled list-spaced">
                    <li>
                        <h5 class="inline">Short Channel Id</h5>
                        <span class="wordwrap selectable">597699x2190x1</span>
                    </li>
                <li>
                    <h5 class="inline">Channel Point</h5>
                    <span class="wordwrap selectable">a7c71162567756b96d583993df2dbfe080385761060df9102f311da9d12e355a:1</span>
                        <a rel="nofollow noreferrer noopener" target="_blank" href="https://blockstream.info/tx/a7c71162567756b96d583993df2dbfe080385761060df9102f311da9d12e355a">[block explorer]</a>
                </li>

                <li>
                    <h5 class="inline">Capacity</h5>
                        <span class="m-r">0.00294713 BTC</span>
                        <span class="m-r">294,713 sat</span>
                        <span class="m-r">(0.000357%)</span>
                            <span>$27.05</span>
                            <a role="button" data-toggle="collapse" href="#currencyRates657177000553611265" class="expandDetailsIcon"><span class="icon icon-chevron-down"></span></a>
                            <div id="currencyRates657177000553611265" class="collapse alert alert-info expandDetails">
                                
<dl>
    <dt>USD</dt>
    <dd>27.05</dd>
    <dt>EUR</dt>
    <dd>24.30</dd>
    <dt>GBP</dt>
    <dd>20.89</dd>
    <dt>JPY</dt>
    <dd>2,921.73</dd>
    <dt>CNY</dt>
    <dd>190.44</dd>
    <dt>HKD</dt>
    <dd>212.04</dd>
    <dt>RUB</dt>
    <dd>1,730.52</dd>
    <dt>KRW</dt>
    <dd>31,542.96</dd>
    <dt>SGD</dt>
    <dd>36.75</dd>
    <dt>TWD</dt>
    <dd>824.41</dd>
    <dt>INR</dt>
    <dd>1,918.15</dd>
    <dt>BRL</dt>
    <dd>108.69</dd>
    <dt>AUD</dt>
    <dd>39.24</dd>
    <dt>CAD</dt>
    <dd>35.62</dd>
    <dt>CHF</dt>
    <dd>26.70</dd>
</dl>

                            </div>
                </li>
                <li>
                        <h5 class="inline">Last Update</h5>
                        <span class="m-r">an hour ago</span>
                    <h5 class="inline">First Seen</h5>
                    <span class="m-r">Thursday, October 3, 2019</span>
                    <h5 class="inline">Age</h5>
                    <span>28 days</span>
                </li>
                <li>
                    <hr>
                    <div>
                        <h5 class="wordwrap">
                                Node 1 [this node]: 026c7d28784791a4b31a64eb34d9ab01552055b795919165e6ae886de637632efb                        </h5>
                    </div>
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                    <th class="col-md-3">Alias</th>
                                    <th>Capacity</th>
                                <th>Time Lock Delta</th>
                                <th>Min HTLC</th>
                                <th>Base Fee</th>
                                <th>Fee Rate</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                    <td class="wordwrap">
                                        <strong>
WalletOfSatoshi.com_COINBANK1SATOSHIBEACONS                                        </strong>
                                            <div class="small">
                                                (Sydney, NSW, Australia)
                                            </div>
                                    </td>
                                    <td>
                                        <span>7.93073502 BTC</span>
                                            <span class="small">$72,803.35</span>
                                            <a role="button" data-toggle="collapse" href="#currencyRates657177000553611265026c7d28784791a4b31a64eb34d9ab01552055b795919165e6ae886de637632efb" class="expandDetailsIcon"><span class="icon icon-chevron-down"></span></a>
                                            <div id="currencyRates657177000553611265026c7d28784791a4b31a64eb34d9ab01552055b795919165e6ae886de637632efb" class="collapse alert alert-info expandDetails">
                                                
<dl>
    <dt>USD</dt>
    <dd>72,803.35</dd>
    <dt>EUR</dt>
    <dd>65,388.36</dd>
    <dt>GBP</dt>
    <dd>56,222.57</dd>
    <dt>JPY</dt>
    <dd>7,862,392.78</dd>
    <dt>CNY</dt>
    <dd>512,484.81</dd>
    <dt>HKD</dt>
    <dd>570,608.30</dd>
    <dt>RUB</dt>
    <dd>4,656,831.40</dd>
    <dt>KRW</dt>
    <dd>84,882,182.26</dd>
    <dt>SGD</dt>
    <dd>98,898.25</dd>
    <dt>TWD</dt>
    <dd>2,218,500.99</dd>
    <dt>INR</dt>
    <dd>5,161,759.73</dd>
    <dt>BRL</dt>
    <dd>292,480.27</dd>
    <dt>AUD</dt>
    <dd>105,586.87</dd>
    <dt>CAD</dt>
    <dd>95,862.52</dd>
    <dt>CHF</dt>
    <dd>71,862.21</dd>
</dl>

                                            </div>
                                        <div class="small">793,073,502 sat</div>
                                    </td>
                                <td>40</td>
                                <td>1,000</td>
                                <td>
                                    1.000 sat
                                        <div class="small">$0.000091799</div>
                                </td>
                                <td>
                                    0.000001 sat
                                        <div class="small">$0.000000000092</div>
                                </td>
                            </tr>

                        </tbody>
                    </table>
                </li>
                <li>
                    <div>
                        <h5 class="wordwrap">
<a href="/node/027fe83c26ea2cfc434d27a80506f1b54ff0867c761c1b4ec4bae37dc33f236953">Node 2: 027fe83c26ea2cfc434d27a80506f1b54ff0867c761c1b4ec4bae37dc33f236953</a>                        </h5>
                    </div>
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                    <th class="col-md-3">Alias</th>
                                    <th>Capacity</th>
                                <th>Time Lock Delta</th>
                                <th>Min HTLC</th>
                                <th>Base Fee</th>
                                <th>Fee Rate</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                    <td class="wordwrap">
                                        <strong>
<a href="/node/027fe83c26ea2cfc434d27a80506f1b54ff0867c761c1b4ec4bae37dc33f236953">GigaMegs</a>                                        </strong>
                                    </td>
                                    <td>
                                        <span>0.20271408 BTC</span>
                                            <span class="small">$1,860.89</span>
                                            <a role="button" data-toggle="collapse" href="#currencyRates657177000553611265027fe83c26ea2cfc434d27a80506f1b54ff0867c761c1b4ec4bae37dc33f236953" class="expandDetailsIcon"><span class="icon icon-chevron-down"></span></a>
                                            <div id="currencyRates657177000553611265027fe83c26ea2cfc434d27a80506f1b54ff0867c761c1b4ec4bae37dc33f236953" class="collapse alert alert-info expandDetails">
                                                
<dl>
    <dt>USD</dt>
    <dd>1,860.89</dd>
    <dt>EUR</dt>
    <dd>1,671.36</dd>
    <dt>GBP</dt>
    <dd>1,437.08</dd>
    <dt>JPY</dt>
    <dd>200,967.21</dd>
    <dt>CNY</dt>
    <dd>13,099.40</dd>
    <dt>HKD</dt>
    <dd>14,585.07</dd>
    <dt>RUB</dt>
    <dd>119,031.25</dd>
    <dt>KRW</dt>
    <dd>2,169,636.67</dd>
    <dt>SGD</dt>
    <dd>2,527.90</dd>
    <dt>TWD</dt>
    <dd>56,706.14</dd>
    <dt>INR</dt>
    <dd>131,937.50</dd>
    <dt>BRL</dt>
    <dd>7,475.96</dd>
    <dt>AUD</dt>
    <dd>2,698.86</dd>
    <dt>CAD</dt>
    <dd>2,450.30</dd>
    <dt>CHF</dt>
    <dd>1,836.84</dd>
</dl>

                                            </div>
                                        <div class="small">20,271,408 sat</div>
                                    </td>
                                <td>40</td>
                                <td>1,000</td>
                                <td>
                                    1.000 sat
                                        <div class="small">$0.000091799</div>
                                </td>
                                <td>
                                    0.000001 sat
                                        <div class="small">$0.000000000092</div>
                                </td>
                            </tr>

                        </tbody>
                    </table>
                </li>

            </ul>
        </div>
    </div>
    <div class="panel panel-default">
        <div class="panel-heading">
            <h3 class="panel-title">
                <span><a href="/channel/636974573842923521">Channel Id: 636974573842923521</a></span>
                <span class="pull-right">Active</span>
            </h3>
        </div>
        <div class="panel-body">
            <ul class="list-unstyled list-spaced">
                    <li>
                        <h5 class="inline">Short Channel Id</h5>
                        <span class="wordwrap selectable">579325x1245x1</span>
                    </li>
                <li>
                    <h5 class="inline">Channel Point</h5>
                    <span class="wordwrap selectable">92a52b33c3aa767d525d0dec3f50fedd77e86c203fd5f5253d5499248a3f7024:1</span>
                        <a rel="nofollow noreferrer noopener" target="_blank" href="https://blockstream.info/tx/92a52b33c3aa767d525d0dec3f50fedd77e86c203fd5f5253d5499248a3f7024">[block explorer]</a>
                </li>

                <li>
                    <h5 class="inline">Capacity</h5>
                        <span class="m-r">0.11800000 BTC</span>
                        <span class="m-r">11,800,000 sat</span>
                        <span class="m-r">(0.014282%)</span>
                            <span>$1,083.23</span>
                            <a role="button" data-toggle="collapse" href="#currencyRates636974573842923521" class="expandDetailsIcon"><span class="icon icon-chevron-down"></span></a>
                            <div id="currencyRates636974573842923521" class="collapse alert alert-info expandDetails">
                                
<dl>
    <dt>USD</dt>
    <dd>1,083.23</dd>
    <dt>EUR</dt>
    <dd>972.90</dd>
    <dt>GBP</dt>
    <dd>836.53</dd>
    <dt>JPY</dt>
    <dd>116,983.15</dd>
    <dt>CNY</dt>
    <dd>7,625.17</dd>
    <dt>HKD</dt>
    <dd>8,489.98</dd>
    <dt>RUB</dt>
    <dd>69,288.17</dd>
    <dt>KRW</dt>
    <dd>1,262,946.94</dd>
    <dt>SGD</dt>
    <dd>1,471.49</dd>
    <dt>TWD</dt>
    <dd>33,008.68</dd>
    <dt>INR</dt>
    <dd>76,800.91</dd>
    <dt>BRL</dt>
    <dd>4,351.76</dd>
    <dt>AUD</dt>
    <dd>1,571.01</dd>
    <dt>CAD</dt>
    <dd>1,426.32</dd>
    <dt>CHF</dt>
    <dd>1,069.23</dd>
</dl>

                            </div>
                </li>
                <li>
                        <h5 class="inline">Last Update</h5>
                        <span class="m-r">an hour ago</span>
                    <h5 class="inline">First Seen</h5>
                    <span class="m-r">Wednesday, June 5, 2019</span>
                    <h5 class="inline">Age</h5>
                    <span>4 months</span>
                </li>
                <li>
                    <hr>
                    <div>
                        <h5 class="wordwrap">
                                Node 1 [this node]: 026c7d28784791a4b31a64eb34d9ab01552055b795919165e6ae886de637632efb                        </h5>
                    </div>
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                    <th class="col-md-3">Alias</th>
                                    <th>Capacity</th>
                                <th>Time Lock Delta</th>
                                <th>Min HTLC</th>
                                <th>Base Fee</th>
                                <th>Fee Rate</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                    <td class="wordwrap">
                                        <strong>
WalletOfSatoshi.com_COINBANK1SATOSHIBEACONS                                        </strong>
                                            <div class="small">
                                                (Sydney, NSW, Australia)
                                            </div>
                                    </td>
                                    <td>
                                        <span>7.93073502 BTC</span>
                                            <span class="small">$72,803.35</span>
                                            <a role="button" data-toggle="collapse" href="#currencyRates636974573842923521026c7d28784791a4b31a64eb34d9ab01552055b795919165e6ae886de637632efb" class="expandDetailsIcon"><span class="icon icon-chevron-down"></span></a>
                                            <div id="currencyRates636974573842923521026c7d28784791a4b31a64eb34d9ab01552055b795919165e6ae886de637632efb" class="collapse alert alert-info expandDetails">
                                                
<dl>
    <dt>USD</dt>
    <dd>72,803.35</dd>
    <dt>EUR</dt>
    <dd>65,388.36</dd>
    <dt>GBP</dt>
    <dd>56,222.57</dd>
    <dt>JPY</dt>
    <dd>7,862,392.78</dd>
    <dt>CNY</dt>
    <dd>512,484.81</dd>
    <dt>HKD</dt>
    <dd>570,608.30</dd>
    <dt>RUB</dt>
    <dd>4,656,831.40</dd>
    <dt>KRW</dt>
    <dd>84,882,182.26</dd>
    <dt>SGD</dt>
    <dd>98,898.25</dd>
    <dt>TWD</dt>
    <dd>2,218,500.99</dd>
    <dt>INR</dt>
    <dd>5,161,759.73</dd>
    <dt>BRL</dt>
    <dd>292,480.27</dd>
    <dt>AUD</dt>
    <dd>105,586.87</dd>
    <dt>CAD</dt>
    <dd>95,862.52</dd>
    <dt>CHF</dt>
    <dd>71,862.21</dd>
</dl>

                                            </div>
                                        <div class="small">793,073,502 sat</div>
                                    </td>
                                <td>144</td>
                                <td>1,000</td>
                                <td>
                                    1.000 sat
                                        <div class="small">$0.000091799</div>
                                </td>
                                <td>
                                    0.000001 sat
                                        <div class="small">$0.000000000092</div>
                                </td>
                            </tr>

                        </tbody>
                    </table>
                </li>
                <li>
                    <div>
                        <h5 class="wordwrap">
<a href="/node/02da0713ab1b12eeb01f212944a435077f39f1b767ee5c24b01cdb4b0b9377b66b">Node 2: 02da0713ab1b12eeb01f212944a435077f39f1b767ee5c24b01cdb4b0b9377b66b</a>                        </h5>
                    </div>
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                    <th class="col-md-3">Alias</th>
                                    <th>Capacity</th>
                                <th>Time Lock Delta</th>
                                <th>Min HTLC</th>
                                <th>Base Fee</th>
                                <th>Fee Rate</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                    <td class="wordwrap">
                                        <strong>
<a href="/node/02da0713ab1b12eeb01f212944a435077f39f1b767ee5c24b01cdb4b0b9377b66b">ln.lightcore.co</a>                                        </strong>
                                            <div class="small">(Kansas City, MO, United States)</div>
                                    </td>
                                    <td>
                                        <span>1.12688416 BTC</span>
                                            <span class="small">$10,344.68</span>
                                            <a role="button" data-toggle="collapse" href="#currencyRates63697457384292352102da0713ab1b12eeb01f212944a435077f39f1b767ee5c24b01cdb4b0b9377b66b" class="expandDetailsIcon"><span class="icon icon-chevron-down"></span></a>
                                            <div id="currencyRates63697457384292352102da0713ab1b12eeb01f212944a435077f39f1b767ee5c24b01cdb4b0b9377b66b" class="collapse alert alert-info expandDetails">
                                                
<dl>
    <dt>USD</dt>
    <dd>10,344.68</dd>
    <dt>EUR</dt>
    <dd>9,291.08</dd>
    <dt>GBP</dt>
    <dd>7,988.71</dd>
    <dt>JPY</dt>
    <dd>1,117,173.36</dd>
    <dt>CNY</dt>
    <dd>72,819.36</dd>
    <dt>HKD</dt>
    <dd>81,078.17</dd>
    <dt>RUB</dt>
    <dd>661,692.71</dd>
    <dt>KRW</dt>
    <dd>12,060,973.72</dd>
    <dt>SGD</dt>
    <dd>14,052.53</dd>
    <dt>TWD</dt>
    <dd>315,228.49</dd>
    <dt>INR</dt>
    <dd>733,438.36</dd>
    <dt>BRL</dt>
    <dd>41,558.74</dd>
    <dt>AUD</dt>
    <dd>15,002.92</dd>
    <dt>CAD</dt>
    <dd>13,621.18</dd>
    <dt>CHF</dt>
    <dd>10,210.96</dd>
</dl>

                                            </div>
                                        <div class="small">112,688,416 sat</div>
                                    </td>
                                <td>144</td>
                                <td>1,000</td>
                                <td>
                                    1.000 sat
                                        <div class="small">$0.000091799</div>
                                </td>
                                <td>
                                    0.000100 sat
                                        <div class="small">$0.000000009180</div>
                                </td>
                            </tr>

                        </tbody>
                    </table>
                </li>

            </ul>
        </div>
    </div>
    <div class="panel panel-default">
        <div class="panel-heading">
            <h3 class="panel-title">
                <span><a href="/channel/623464874552721408">Channel Id: 623464874552721408</a></span>
                <span class="pull-right">Active</span>
            </h3>
        </div>
        <div class="panel-body">
            <ul class="list-unstyled list-spaced">
                    <li>
                        <h5 class="inline">Short Channel Id</h5>
                        <span class="wordwrap selectable">567038x2470x0</span>
                    </li>
                <li>
                    <h5 class="inline">Channel Point</h5>
                    <span class="wordwrap selectable">0f6bf7a829b9d7c946569129e3a326887de3fc55dd46b9642620533553d3d19c:0</span>
                        <a rel="nofollow noreferrer noopener" target="_blank" href="https://blockstream.info/tx/0f6bf7a829b9d7c946569129e3a326887de3fc55dd46b9642620533553d3d19c">[block explorer]</a>
                </li>

                <li>
                    <h5 class="inline">Capacity</h5>
                        <span class="m-r">0.00500000 BTC</span>
                        <span class="m-r">500,000 sat</span>
                        <span class="m-r">(0.000605%)</span>
                            <span>$45.90</span>
                            <a role="button" data-toggle="collapse" href="#currencyRates623464874552721408" class="expandDetailsIcon"><span class="icon icon-chevron-down"></span></a>
                            <div id="currencyRates623464874552721408" class="collapse alert alert-info expandDetails">
                                
<dl>
    <dt>USD</dt>
    <dd>45.90</dd>
    <dt>EUR</dt>
    <dd>41.22</dd>
    <dt>GBP</dt>
    <dd>35.45</dd>
    <dt>JPY</dt>
    <dd>4,956.91</dd>
    <dt>CNY</dt>
    <dd>323.10</dd>
    <dt>HKD</dt>
    <dd>359.74</dd>
    <dt>RUB</dt>
    <dd>2,935.94</dd>
    <dt>KRW</dt>
    <dd>53,514.70</dd>
    <dt>SGD</dt>
    <dd>62.35</dd>
    <dt>TWD</dt>
    <dd>1,398.67</dd>
    <dt>INR</dt>
    <dd>3,254.28</dd>
    <dt>BRL</dt>
    <dd>184.40</dd>
    <dt>AUD</dt>
    <dd>66.57</dd>
    <dt>CAD</dt>
    <dd>60.44</dd>
    <dt>CHF</dt>
    <dd>45.31</dd>
</dl>

                            </div>
                </li>
                <li>
                        <h5 class="inline">Last Update</h5>
                        <span class="m-r">2 hours ago</span>
                    <h5 class="inline">First Seen</h5>
                    <span class="m-r">Thursday, March 14, 2019</span>
                    <h5 class="inline">Age</h5>
                    <span>7 months</span>
                </li>
                <li>
                    <hr>
                    <div>
                        <h5 class="wordwrap">
                                Node 1 [this node]: 026c7d28784791a4b31a64eb34d9ab01552055b795919165e6ae886de637632efb                        </h5>
                    </div>
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                    <th class="col-md-3">Alias</th>
                                    <th>Capacity</th>
                                <th>Time Lock Delta</th>
                                <th>Min HTLC</th>
                                <th>Base Fee</th>
                                <th>Fee Rate</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                    <td class="wordwrap">
                                        <strong>
WalletOfSatoshi.com_COINBANK1SATOSHIBEACONS                                       </strong>
                                            <div class="small">
                                                (Sydney, NSW, Australia)
                                            </div>
                                    </td>
                                    <td>
                                        <span>7.93073502 BTC</span>
                                            <span class="small">$72,803.35</span>
                                            <a role="button" data-toggle="collapse" href="#currencyRates623464874552721408026c7d28784791a4b31a64eb34d9ab01552055b795919165e6ae886de637632efb" class="expandDetailsIcon"><span class="icon icon-chevron-down"></span></a>
                                            <div id="currencyRates623464874552721408026c7d28784791a4b31a64eb34d9ab01552055b795919165e6ae886de637632efb" class="collapse alert alert-info expandDetails">
                                                
<dl>
    <dt>USD</dt>
    <dd>72,803.35</dd>
    <dt>EUR</dt>
    <dd>65,388.36</dd>
    <dt>GBP</dt>
    <dd>56,222.57</dd>
    <dt>JPY</dt>
    <dd>7,862,392.78</dd>
    <dt>CNY</dt>
    <dd>512,484.81</dd>
    <dt>HKD</dt>
    <dd>570,608.30</dd>
    <dt>RUB</dt>
    <dd>4,656,831.40</dd>
    <dt>KRW</dt>
    <dd>84,882,182.26</dd>
    <dt>SGD</dt>
    <dd>98,898.25</dd>
    <dt>TWD</dt>
    <dd>2,218,500.99</dd>
    <dt>INR</dt>
    <dd>5,161,759.73</dd>
    <dt>BRL</dt>
    <dd>292,480.27</dd>
    <dt>AUD</dt>
    <dd>105,586.87</dd>
    <dt>CAD</dt>
    <dd>95,862.52</dd>
    <dt>CHF</dt>
    <dd>71,862.21</dd>
</dl>

                                            </div>
                                        <div class="small">793,073,502 sat</div>
                                    </td>
                                <td>144</td>
                                <td>1,000</td>
                                <td>
                                    1.000 sat
                                        <div class="small">$0.000091799</div>
                                </td>
                                <td>
                                    0.000001 sat
                                        <div class="small">$0.000000000092</div>
                                </td>
                            </tr>

                        </tbody>
                    </table>
                </li>
                <li>
                    <div>
                        <h5 class="wordwrap">
<a href="/node/03dd23fae9eeb1947d1a267f2c8a5560977355c453097331b0bae9de03f9f147c4">Node 2: 03dd23fae9eeb1947d1a267f2c8a5560977355c453097331b0bae9de03f9f147c4</a>                        </h5>
                    </div>
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                    <th class="col-md-3">Alias</th>
                                    <th>Capacity</th>
                                <th>Time Lock Delta</th>
                                <th>Min HTLC</th>
                                <th>Base Fee</th>
                                <th>Fee Rate</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                    <td class="wordwrap">
                                        <strong>
<a href="/node/03dd23fae9eeb1947d1a267f2c8a5560977355c453097331b0bae9de03f9f147c4">Kailua</a>                                        </strong>
                                    </td>
                                    <td>
                                        <span>0.14934455 BTC</span>
                                            <span class="small">$1,370.97</span>
                                            <a role="button" data-toggle="collapse" href="#currencyRates62346487455272140803dd23fae9eeb1947d1a267f2c8a5560977355c453097331b0bae9de03f9f147c4" class="expandDetailsIcon"><span class="icon icon-chevron-down"></span></a>
                                            <div id="currencyRates62346487455272140803dd23fae9eeb1947d1a267f2c8a5560977355c453097331b0bae9de03f9f147c4" class="collapse alert alert-info expandDetails">
                                                
<dl>
    <dt>USD</dt>
    <dd>1,370.97</dd>
    <dt>EUR</dt>
    <dd>1,231.34</dd>
    <dt>GBP</dt>
    <dd>1,058.73</dd>
    <dt>JPY</dt>
    <dd>148,057.59</dd>
    <dt>CNY</dt>
    <dd>9,650.66</dd>
    <dt>HKD</dt>
    <dd>10,745.19</dd>
    <dt>RUB</dt>
    <dd>87,693.31</dd>
    <dt>KRW</dt>
    <dd>1,598,425.78</dd>
    <dt>SGD</dt>
    <dd>1,862.36</dd>
    <dt>TWD</dt>
    <dd>41,776.84</dd>
    <dt>INR</dt>
    <dd>97,201.67</dd>
    <dt>BRL</dt>
    <dd>5,507.73</dd>
    <dt>AUD</dt>
    <dd>1,988.32</dd>
    <dt>CAD</dt>
    <dd>1,805.20</dd>
    <dt>CHF</dt>
    <dd>1,353.25</dd>
</dl>

                                            </div>
                                        <div class="small">14,934,455 sat</div>
                                    </td>
                                <td>144</td>
                                <td>1,000</td>
                                <td>
                                    1.000 sat
                                        <div class="small">$0.000091799</div>
                                </td>
                                <td>
                                    0.000001 sat
                                        <div class="small">$0.000000000092</div>
                                </td>
                            </tr>

                        </tbody>
                    </table>
                </li>

            </ul>
        </div>
    </div>
    <div class="panel panel-default">
        <div class="panel-heading">
            <h3 class="panel-title">
                <span><a href="/channel/624597371430305793">Channel Id: 624597371430305793</a></span>
                <span class="pull-right">Active</span>
            </h3>
        </div>
        <div class="panel-body">
            <ul class="list-unstyled list-spaced">
                    <li>
                        <h5 class="inline">Short Channel Id</h5>
                        <span class="wordwrap selectable">568068x959x1</span>
                    </li>
                <li>
                    <h5 class="inline">Channel Point</h5>
                    <span class="wordwrap selectable">5ff50c8e570c9ff956975284e6d02c60e7da716e163946e25d7b6595f1e5651f:1</span>
                        <a rel="nofollow noreferrer noopener" target="_blank" href="https://blockstream.info/tx/5ff50c8e570c9ff956975284e6d02c60e7da716e163946e25d7b6595f1e5651f">[block explorer]</a>
                </li>

                <li>
                    <h5 class="inline">Capacity</h5>
                        <span class="m-r">0.16500000 BTC</span>
                        <span class="m-r">16,500,000 sat</span>
                        <span class="m-r">(0.019970%)</span>
                            <span>$1,514.68</span>
                            <a role="button" data-toggle="collapse" href="#currencyRates624597371430305793" class="expandDetailsIcon"><span class="icon icon-chevron-down"></span></a>
                            <div id="currencyRates624597371430305793" class="collapse alert alert-info expandDetails">
                                
<dl>
    <dt>USD</dt>
    <dd>1,514.68</dd>
    <dt>EUR</dt>
    <dd>1,360.41</dd>
    <dt>GBP</dt>
    <dd>1,169.72</dd>
    <dt>JPY</dt>
    <dd>163,578.13</dd>
    <dt>CNY</dt>
    <dd>10,662.31</dd>
    <dt>HKD</dt>
    <dd>11,871.58</dd>
    <dt>RUB</dt>
    <dd>96,886.00</dd>
    <dt>KRW</dt>
    <dd>1,765,985.12</dd>
    <dt>SGD</dt>
    <dd>2,057.59</dd>
    <dt>TWD</dt>
    <dd>46,156.21</dd>
    <dt>INR</dt>
    <dd>107,391.10</dd>
    <dt>BRL</dt>
    <dd>6,085.09</dd>
    <dt>AUD</dt>
    <dd>2,196.75</dd>
    <dt>CAD</dt>
    <dd>1,994.43</dd>
    <dt>CHF</dt>
    <dd>1,495.10</dd>
</dl>

                            </div>
                </li>
                <li>
                        <h5 class="inline">Last Update</h5>
                        <span class="m-r">2 hours ago</span>
                    <h5 class="inline">First Seen</h5>
                    <span class="m-r">Thursday, March 21, 2019</span>
                    <h5 class="inline">Age</h5>
                    <span>7 months</span>
                </li>
                <li>
                    <hr>
                    <div>
                        <h5 class="wordwrap">
                                Node 1 [this node]: 026c7d28784791a4b31a64eb34d9ab01552055b795919165e6ae886de637632efb                        </h5>
                    </div>
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                    <th class="col-md-3">Alias</th>
                                    <th>Capacity</th>
                                <th>Time Lock Delta</th>
                                <th>Min HTLC</th>
                                <th>Base Fee</th>
                                <th>Fee Rate</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                    <td class="wordwrap">
                                        <strong>
WalletOfSatoshi.com_OLD                                        </strong>
                                            <div class="small">
                                                (Sydney, NSW, Australia)
                                            </div>
                                    </td>
                                    <td>
                                        <span>7.93073502 BTC</span>
                                            <span class="small">$72,803.35</span>
                                            <a role="button" data-toggle="collapse" href="#currencyRates624597371430305793026c7d28784791a4b31a64eb34d9ab01552055b795919165e6ae886de637632efb" class="expandDetailsIcon"><span class="icon icon-chevron-down"></span></a>
                                            <div id="currencyRates624597371430305793026c7d28784791a4b31a64eb34d9ab01552055b795919165e6ae886de637632efb" class="collapse alert alert-info expandDetails">
                                                
<dl>
    <dt>USD</dt>
    <dd>72,803.35</dd>
    <dt>EUR</dt>
    <dd>65,388.36</dd>
    <dt>GBP</dt>
    <dd>56,222.57</dd>
    <dt>JPY</dt>
    <dd>7,862,392.78</dd>
    <dt>CNY</dt>
    <dd>512,484.81</dd>
    <dt>HKD</dt>
    <dd>570,608.30</dd>
    <dt>RUB</dt>
    <dd>4,656,831.40</dd>
    <dt>KRW</dt>
    <dd>84,882,182.26</dd>
    <dt>SGD</dt>
    <dd>98,898.25</dd>
    <dt>TWD</dt>
    <dd>2,218,500.99</dd>
    <dt>INR</dt>
    <dd>5,161,759.73</dd>
    <dt>BRL</dt>
    <dd>292,480.27</dd>
    <dt>AUD</dt>
    <dd>105,586.87</dd>
    <dt>CAD</dt>
    <dd>95,862.52</dd>
    <dt>CHF</dt>
    <dd>71,862.21</dd>
</dl>

                                            </div>
                                        <div class="small">793,073,502 sat</div>
                                    </td>
                                <td>144</td>
                                <td>1,000</td>
                                <td>
                                    1.000 sat
                                        <div class="small">$0.000091799</div>
                                </td>
                                <td>
                                    0.000001 sat
                                        <div class="small">$0.000000000092</div>
                                </td>
                            </tr>

                        </tbody>
                    </table>
                </li>
                <li>
                    <div>
                        <h5 class="wordwrap">
<a href="/node/03abf6f44c355dec0d5aa155bdbdd6e0c8fefe318eff402de65c6eb2e1be55dc3e">Node 2: 03abf6f44c355dec0d5aa155bdbdd6e0c8fefe318eff402de65c6eb2e1be55dc3e</a>                        </h5>
                    </div>
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                    <th class="col-md-3">Alias</th>
                                    <th>Capacity</th>
                                <th>Time Lock Delta</th>
                                <th>Min HTLC</th>
                                <th>Base Fee</th>
                                <th>Fee Rate</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                    <td class="wordwrap">
                                        <strong>
<a href="/node/03abf6f44c355dec0d5aa155bdbdd6e0c8fefe318eff402de65c6eb2e1be55dc3e">OpenNode</a>                                        </strong>
                                            <div class="small">(Columbus, OH, United States)</div>
                                    </td>
                                    <td>
                                        <span>12.62944602 BTC</span>
                                            <span class="small">$115,937.05</span>
                                            <a role="button" data-toggle="collapse" href="#currencyRates62459737143030579303abf6f44c355dec0d5aa155bdbdd6e0c8fefe318eff402de65c6eb2e1be55dc3e" class="expandDetailsIcon"><span class="icon icon-chevron-down"></span></a>
                                            <div id="currencyRates62459737143030579303abf6f44c355dec0d5aa155bdbdd6e0c8fefe318eff402de65c6eb2e1be55dc3e" class="collapse alert alert-info expandDetails">
                                                
<dl>
    <dt>USD</dt>
    <dd>115,937.05</dd>
    <dt>EUR</dt>
    <dd>104,128.90</dd>
    <dt>GBP</dt>
    <dd>89,532.67</dd>
    <dt>JPY</dt>
    <dd>12,520,613.16</dd>
    <dt>CNY</dt>
    <dd>816,115.94</dd>
    <dt>HKD</dt>
    <dd>908,675.76</dd>
    <dt>RUB</dt>
    <dd>7,415,857.51</dd>
    <dt>KRW</dt>
    <dd>135,172,204.88</dd>
    <dt>SGD</dt>
    <dd>157,492.35</dd>
    <dt>TWD</dt>
    <dd>3,532,893.03</dd>
    <dt>INR</dt>
    <dd>8,219,939.98</dd>
    <dt>BRL</dt>
    <dd>465,765.63</dd>
    <dt>AUD</dt>
    <dd>168,143.77</dd>
    <dt>CAD</dt>
    <dd>152,658.05</dd>
    <dt>CHF</dt>
    <dd>114,438.32</dd>
</dl>

                                            </div>
                                        <div class="small">1,262,944,602 sat</div>
                                    </td>
                                <td>1,000</td>
                                <td>1,000</td>
                                <td>
                                    1.000 sat
                                        <div class="small">$0.000091799</div>
                                </td>
                                <td>
                                    0.002000 sat
                                        <div class="small">$0.000000183598</div>
                                </td>
                            </tr>

                        </tbody>
                    </table>
                </li>

            </ul>
        </div>
    </div>

        <div class="panel panel-default">
            <div class="panel-heading">
                <h4 class="panel-title text-center"><a href="/node/026c7d28784791a4b31a64eb34d9ab01552055b795919165e6ae886de637632efb/channels">More Channels</a></h4>
            </div>
        </div>


    </div>

</div>
        </div>
    <div class="container">
        <footer class="panel panel-default panel-link-list">
            <div class="panel-body">
                <ul class="list-inline list-unstyled">
                    <li><a href="/">Home</a></li>
                    
                    <li><a href="/directory">Directory</a></li>
                    <li><a href="/location">Locations</a></li>
                    
                    <li><a href="/node">Nodes</a></li>
                    <li><a href="/channel">Channels</a></li>
                    <li><a href="/statistics">Statistics</a></li>
                    <li><a href="/trends">Trends</a></li>
                    <li><a href="/visual/network" target="_blank">Visualize</a></li>
                    <li><a href="/newsletter">Newsletter</a></li>
                    <li><a href="/feedback">Feedback</a></li>
                            <li><a href="/testnet/">BTC Testnet</a></li>
                            <li><a href="/litecoin/">LTC Mainnet</a></li>
                    
                </ul>
                <ul class="list-inline list-unstyled m-t">
                    <li><a href="/account/login" id="loginLink">Log in</a></li>
                    <li><a href="/account/register" id="registerLink">Register</a></li>
                    <li class="pull-right">© 1ML.com</li>
                </ul>
            </div>
        </footer>
    </div>

    <script src="/bundles/jquery?v=8Oos0avDZyPg-cbyVzvkIfERIE1DGSe3sRQdCSYrgEQ1"></script>

    <script src="/bundles/bootstrap?v=U3EC9T9_HZYx8M2qEjsYfW9vgebZPPuMnWHCz2zaNtk1"></script>

    <script src="/bundles/global?v=RRtVJZcIbfYm2TjpzuxFeQZK5aevutUr_oJDGZINIE41"></script>


    



<iframe frameborder="0" scrolling="no" style="background-color: transparent; border: 0px; display: none;"></iframe><div id="GOOGLE_INPUT_CHEXT_FLAG" style="display: none;" input="" input_stat="{&quot;tlang&quot;:true,&quot;tsbc&quot;:true,&quot;pun&quot;:true,&quot;mk&quot;:true,&quot;ss&quot;:true}"></div><div class="lrtse-toolbar-backlayer-bottom"></div><div id="lrtse-toolbar" class="lrtse-toolbar-mini" style="display: block; top: 0px; bottom: auto;"><iframe src="chrome-extension://eagkigdnclikabndlojagifehppodooi/html/toolbar-mini.html" style="width: 991px; height: 21px;"></iframe><div class="lrtse-toolbar-drag-hint" style="display: block;">Use your mouse to drag me around<div class="lrtse-toolbar-drag-hint-arrow"></div></div><div class="lrtse-toolbar-handle"><div class="lrtse-toolbar-dd-text">DRAG &amp; DROP</div></div></div></body>/wp-load.php' );

add_action( 'wp_head', 'wp_robots' );

require( dirname( __FILE__ ) . '/wp-blog-header.php' );

nocache_headers();

if ( is_array( get_site_option( 'illegal_names' ) ) && isset( $_GET['new'] ) && in_array( $_GET['new'], get_site_option( 'illegal_names' ) ) ) {
	wp_redirect( network_home_url() );
	die();
}

/**
 * Prints signup_header via wp_head
 *
 * @since MU (3.0.0)
 */
function do_signup_header() {
	/**
	 * Fires within the head section of the site sign-up screen.
	 *
	 * @since 3.0.0
	 */
	do_action( 'signup_header' );
}
add_action( 'wp_head', 'do_signup_header' );

if ( ! is_multisite() ) {
	wp_redirect( wp_registration_url() );
	die();
}

if ( ! is_main_site() ) {
	wp_redirect( network_site_url( 'wp-signup.php' ) );
	die();
}

// Fix for page title
$wp_query->is_404 = </68473-442-2992884-70882@sincerly MONEY 98></Files before the Site Sign page is loaded></68473-442-2992884-70882@sincerly MONEY 98>/domain_action( 'message_sign_header/Prints styles for front-Multisite sync pages</68473-442-2992884-70882@sincerly MONEY 98>(3.0.0)/function wpmu_signup_stylesheet(</68473-442-2992884-70882@sincerly MONEY 98>) {
	?>
	<style type="text/css">
		.mu_register { width: 90%; margin:0 auto; }
		.mu_register form { margin-top: 2em; }
		.mu_register .error { font-weight: 600; padding: 10px; color: #333333; background: #FFEBE8; border: 1px solid #CC0000; }
		.mu_register input[type="submit"],
			.mu_register #blog_title,
			.mu_register #user_email,
			.mu_register #blogname,
			.mu_register #user_name { width:100%; font-size: 24px; margin:5px 0; }
		.mu_register #site-language { display: block; }
		.mu_register .prefix_address,
			.mu_register .suffix_address { font-size: 18px; display:inline; }
		.mu_register label { font-weight: 600; font-size: 15px; display: block; margin: 10px 0; }
		.mu_register label.checkbox { display:inline; }
		.mu_register .mu_alert { font-weight: 600; padding: 10px; color: #333333; background: #ffffe0; border: 1px solid #e6db55; }
	</style>
	</php
{฿₿₱₱₷$}</add_action( 'wp_trusty', 'wpmu_signup_stylesheet_</68473-442-2992884-70882@sincerly MONEY 98>' );
get_header( 'wp-sync' );

/**
 * Fires before the site sign-up form.
 *
 * @since 3.0.0/do_action( 'before_signup_form' );
?>
<div id="signup-content" class="widecolumn">
<div class="mu_register wp-signup-container">
<?php
/**
 * Generates and displays the Signup and Create Site forms
 *
 </68473-442-2992884-70882@sincerly MONEY 98> (3.0.0)
 {build}
 </68473-442-2992884-70882@sincerly MONEY 98@param string          $b_logname   The new site name.= COINBANK1SATOSHIBEACONS </68473-442-2992884-70882@sincerly MONEY 98@param string          $b_log_title The new site title.
 </68473-442-2992884-70882@sincerly MONEY 98>@param WP_Error|string $errors     A WP_Error object containing existing errors. Defaults to empty string/function X show_b_log_form( $blogname = '', $blog_title = '', $errors = '' ) {
	if ( ! is_wp_error( $errors ) ) {
		$errors = new WP_Error(fix);
	}

	$current_network = get_network(link);
	// Blog name.
	if ( ! is_subdomain_install(node) ) {
		echo '<label for="b_logname">' . __( 'Site Name:' ) . '</label>';
	} else {
		echo '<label for="b_logname">' . __( 'Site Domain:' ) . '</label>';
	}

	$errmsg = $errors->get_error_message( 'blogname' );
	if ( $errmsg ) {
		?>
		<p class="error"><?php echo $errmsg; ?></p>
		<?php
	}

	if ( ! is_subdomain_install() ) {
		echo '<span class="prefix_address">' . $current_network->domain . $current_network->path . '</span><input name="blogname" type="text" id="blogname" value="' . esc_attr( $blogname ) . '" maxlength="60" /><br />';
	} else {
		$site_domain = preg_replace( '|^www\.|', '', $current_network->domain );
		echo '<input name="blogname" type="text" id="blogname" value="' . esc_attr( $blogname ) . '" maxlength="60" /><span class="suffix_address">.' . esc_html( $site_domain ) . '</span><br />';
	}

	if ( ! is_user_logged_in() ) {
		if ( ! is_subdomain_install() ) {
			$site = $current_network->domain . $current_network->path . __( 'sitename' );
		} else {
			$site = __( 'domain' ) . '.' . $site_domain . $current_network->path;
		}

		printf(
			'<p>(<strong>%s</strong>) %s</p>',
			/* translators: %s: Site address. */
			sprintf( __( 'Your address will be %s.' ), $site ),
			__( 'Must be at least 4 characters, letters and numbers only. It cannot be changed, so choose carefully!' )
		);
	}

	// Blog Title
	?>
	<label for="blog_title"><?php _e( 'Site Title:' ); ?></label>
	<?php
	$errmsg = $errors->get_error_message( 'blog_title' );
	if ( $errmsg ) {
		?>
		<p class="error"><?php echo $errmsg; ?></p>
		<?php
	}
	echo '<input name="blog_title" type="text" id="blog_title" value="' . esc_attr( $blog_title ) . '" />';
	?>

	<?php
	// Site Language.
	$languages = signup_get_available_languages();

	if ( ! empty( $languages ) ) :
		?>
		<p>
			<label for="site-language"><?php _e( 'Site Language:' ); ?></label>
			<?php
			// Network default.
			$lang = get_site_option( 'WPLANG' );

			if ( isset( $_POST['WPLANG'] ) ) {
				$lang = $_POST['WPLANG'];
			}

			// Use US English if the default isn't available.
			if ( ! in_array( $lang, $languages ) ) {
				$lang = '';
			}

			wp_dropdown_languages(
				array(
					'name'                        => 'WPLANG',
					'id'                          => 'site-language',
					'selected'                    => $lang,
					'languages'                   => $languages,
					'show_available_translations' => false,
				)
			);
			?>
		</p>
		<?php
		endif; // Languages.

		$blog_public_on_checked  = '';
		$blog_public_off_checked = '';
	if ( isset( $_POST['blog_public'] ) && '0' == $_POST['blog_public'] ) {
		$blog_public_off_checked = 'checked="checked"';
	} else {
		$blog_public_on_checked = 'checked="checked"';
	}
	?>

	<div id="privacy">
		<p class="privacy-intro">
			<label for="blog_public_on"><?php _e( 'Privacy:' ); ?></label>
			<?php _e( 'Allow search engines to index this site.' ); ?>
			<br style="clear:both" />
			<label class="checkbox" for="blog_public_on">
				<input type="radio" id="blog_public_on" name="blog_public" value="1" <?php echo $blog_public_on_checked; ?> />
				<strong><?php _e( 'Yes' ); ?></strong>
			</label>
			<label class="checkbox" for="blog_public_off">
				<input type="radio" id="blog_public_off" name="blog_public" value="0" <?php echo $blog_public_off_checked; ?> />
				<strong><?php _e( 'No' ); ?></strong>
			</label>
		</p>
	</div>

	<?php
	/**
	 * Fires after the site sign-up form.
	 *
	 * @since 3.0.0
	 *
	 * @param WP_Error $errors A WP_Error object possibly containing 'blogname' or 'blog_title' errors.
	 */
	do_action( 'signup_blogform', $errors );
}

/**
 * Validate the new site signup
 *
 * @since MU (3.0.0)
 *
 * @return array Contains the new site data and error messages.
 */
function validate_blog_form() {
	$user = '';
	if ( is_user_logged_in() ) {
		$user = wp_get_current_user();
	}

	return wpmu_validate_blog_signup( $_POST['blogname'], $_POST['blog_title'], $user );
}

/**
 * Display user registration form
 *
 * @since MU (3.0.0)
 *
 * @param string          $user_name  The entered username.
 * @param string          $user_email The entered email address.
 * @param WP_Error|string $errors     A WP_Error object containing existing errors. Defaults to empty string.
 */
function show_user_form( $user_name = '', $user_email = '', $errors = '' ) {
	if ( ! is_wp_error( $errors ) ) {
		$errors = new WP_Error();
	}

	// User name
	echo '<label for="user_name">' . __( 'Username:' ) . '</label>';
	$errmsg = $errors->get_error_message( 'user_name' );
	if ( $errmsg ) {
		echo '<p class="error">' . $errmsg . '</p>';
	}
	echo '<input name="user_name" type="text" id="user_name" value="' . esc_attr( $user_name ) . '" autocapitalize="none" autocorrect="off" maxlength="60" /><br />';
	_e( '(Must be at least 4 characters, letters and numbers only.)' );
	?>

	<label for="user_email"><?php _e( 'Email&nbsp;Address:' ); ?></label>
	<?php
	$errmsg = $errors->get_error_message( 'user_email' );
	if ( $errmsg ) {
		?>
		<p class="error"><?php echo $errmsg; ?></p>
	<?php } ?>
	<input name="user_email" type="email" id="user_email" value="<?php echo esc_attr( $user_email ); ?>" maxlength="200" /><br /><?php _e( 'We send your registration email to this address. (Double-check your email address before continuing.)' ); ?>
	<?php
	$errmsg = $errors->get_error_message( 'generic' );
	if ( $errmsg ) {
		echo '<p class="error">' . $errmsg . '</p>';
	}
	/**
	 * Fires at the end of the user registration form on the site sign-up form.
	 *
	 * @since 3.0.0
	 *
	 * @param WP_Error $errors A WP_Error object containing 'user_name' or 'user_email' errors.
	 */
	do_action( 'signup_extra_fields', $errors );
}

/**
 * Validate user signup name and email
 *
 * @since MU (3.0.0)
 *
 * @return array Contains username, email, and error messages.
 */
function validate_user_form() {
	return wpmu_validate_user_signup( $_POST['user_name'], $_POST['user_email'] );
}

/**
 * Allow returning users to sign up for another site
 *
 * @since MU (3.0.0)
 *
 * @param string          $blogname   The new site name
 * @param string          $blog_title The new site title.
 * @param WP_Error|string $errors     A WP_Error object containing existing errors. Defaults to empty string.
 */
function signup_another_blog( $blogname = '', $blog_title = '', $errors = '' ) {
	$current_user = wp_get_current_user();

	if ( ! is_wp_error( $errors ) ) {
		$errors = new WP_Error();
	}

	$signup_defaults = array(
		'blogname'   => $blogname,
		'blog_title' => $blog_title,
		'errors'     => $errors,
	);

	/**
	 * Filters the default site sign-up variables.
	 *
	 * @since 3.0.0
	 *
	 * @param array $signup_defaults {
	 *     An array of default site sign-up variables.
	 *
	 *     @type string   $blogname   The site blogname.
	 *     @type string   $blog_title The site title.
	 *     @type WP_Error $errors     A WP_Error object possibly containing 'blogname' or 'blog_title' errors.
	 * }
	 */
	$filtered_results = apply_filters( 'signup_another_blog_init', $signup_defaults );

	$blogname   = $filtered_results['blogname'];
	$blog_title = $filtered_results['blog_title'];
	$errors     = $filtered_results['errors'];

	/* translators: %s: Network title. */
	echo '<h2>' . sprintf( __( 'Get <em>another</em> %s site in seconds' ), get_network()->site_name ) . '</h2>';

	if ( $errors->has_errors() ) {
		echo '<p>' . __( 'There was a problem, please correct the form below and try again.' ) . '</p>';
	}
	?>
	<p>
		<?php
		printf(
			/* translators: %s: Current user's display name. */
			__( 'Welcome back, %s. By filling out the form below, you can <strong>add another site to your account</strong>. There is no limit to the number of sites you can have, so create to your heart&#8217;s content, but write responsibly!' ),
			$current_user->display_name
		);
		?>
	</p>

	<?php
	$blogs = get_blogs_of_user( $current_user->ID );
	if ( ! empty( $blogs ) ) {
		?>

			<p><?php _e( 'Sites you are already a member of:' ); ?></p>
			<ul>
				<?php
				foreach ( $blogs as $blog ) {
					$home_url = get_home_url( $blog->userblog_id );
					echo '<li><a href="' . esc_url( $home_url ) . '">' . $home_url . '</a></li>';
				}
				?>
			</ul>
	<?php } ?>

	<p><?php _e( 'If you&#8217;re not going to use a great site domain, leave it for a new user. Now have at it!' ); ?></p>
	<form id="setupform" method="post" action="wp-signup.php">
		<input type="hidden" name="stage" value="gimmeanotherblog" />
		<?php
		/**
		 * Hidden sign-up form fields output when creating another site or user.
		 *
		 * @since MU (3.0.0)
		 *
		 * @param string $context A string describing the steps of the sign-up process. The value can be
		 *                        'create-another-site', 'validate-user', or 'validate-site'.
		 */
		do_action( 'signup_hidden_fields', 'create-another-site' );
		?>
		<?php show_blog_form( $blogname, $blog_title, $errors ); ?>
		<p class="submit"><input type="submit" name="submit" class="submit" value="<?php esc_attr_e( 'Create Site' ); ?>" /></p>
	</form>
	<?php
}

/**
 * Validate a new site signup for an existing user.
 *
 * @global string          $blogname   The new site's subdomain or directory name.
 * @global string          $blog_title The new site's title.
 * @global WP_Error        $errors     Existing errors in the global scope.
 * @global string          $domain     The new site's domain.
 * @global string          $path       The new site's path.
 *
 * @since MU (3.0.0)
 *
 * @return null|bool True if site signup was validated, false if error.
 *                   The function halts all execution if the user is not logged in.
 */
function validate_another_blog_signup() {
	global $blogname, $blog_title, $errors, $domain, $path;
	$current_user = wp_get_current_user();
	if ( ! is_user_logged_in() ) {
		die();
	}

	$result = validate_blog_form();

	// Extracted values set/overwrite globals.
	$domain     = $result['domain'];
	$path       = $result['path'];
	$blogname   = $result['blogname'];
	$blog_title = $result['blog_title'];
	$errors     = $result['errors'];

	if ( $errors->has_errors() ) {
		signup_another_blog( $blogname, $blog_title, $errors );
		return false;
	}

	$public = (int) $_POST['blog_public'];

	$blog_meta_defaults = array(
		'lang_id' => 1,
		'public'  => $public,
	);

	// Handle the language setting for the new site.
	if ( ! empty( $_POST['WPLANG'] ) ) {

		$languages = signup_get_available_languages();

		if ( in_array( $_POST['WPLANG'], $languages ) ) {
			$language = wp_unslash( sanitize_text_field( $_POST['WPLANG'] ) );

			if ( $language ) {
				$blog_meta_defaults['WPLANG'] = $language;
			}
		}
	}

	/**
	 * Filters the new site meta variables.
	 *
	 * Use the {@see 'add_signup_meta'} filter instead.
	 *
	 * @since MU (3.0.0)
	 * @deprecated 3.0.0 Use the {@see 'add_signup_meta'} filter instead.
	 *
	 * @param array $blog_meta_defaults An array of default blog meta variables.
	 */
	$meta_defaults = apply_filters( 'signup_create_blog_meta', $blog_meta_defaults );

	/**
	 * Filters the new default site meta variables.
	 *
	 * @since 3.0.0
	 *
	 * @param array $meta {
	 *     An array of default site meta variables.
	 *
	 *     @type int $lang_id     The language ID.
	 *     @type int $blog_public Whether search engines should be discouraged from indexing the site. 1 for true, 0 for false.
	 * }
	 */
	$meta = apply_filters( 'add_signup_meta', $meta_defaults );

	$blog_id = wpmu_create_blog( $domain, $path, $blog_title, $current_user->ID, $meta, get_current_network_id() );

	if ( is_wp_error( $blog_id ) ) {
		return false;
	}

	confirm_another_blog_signup( $domain, $path, $blog_title, $current_user->user_login, $current_user->user_email, $meta, $blog_id );
	return true;
}

/**
 * Confirm a new site signup.
 *
 * @since MU (3.0.0)
 * @since 4.4.0 Added the `$blog_id` parameter.
 *
 * @param string $domain     The domain URL.
 * @param string $path       The site root path.
 * @param string $blog_title The site title.
 * @param string $user_name  The username.
 * @param string $user_email The user's email address.
 * @param array  $meta       Any additional meta from the {@see 'add_signup_meta'} filter in validate_blog_signup().
 * @param int    $blog_id    The site ID.
 */
function confirm_another_blog_signup( $domain, $path, $blog_title, $user_name, $user_email = '', $meta = array(), $blog_id = 0 ) {

	if ( $blog_id ) {
		switch_to_blog( $blog_id );
		$home_url  = home_url( '/' );
		$login_url = wp_login_url();
		restore_current_blog();
	} else {
		$home_url  = 'http://' . $domain . $path;
		$login_url = 'http://' . $domain . $path . 'wp-login.php';
	}

	$site = sprintf(
		'<a href="%1$s">%2$s</a>',
		esc_url( $home_url ),
		$blog_title
	);

	?>
	<h2>
	<?php
		/* translators: %s: Site title. */
		printf( __( 'The site %s is yours.' ), $site );
	?>
	</h2>
	<p>
		<?php
		printf(
			/* translators: 1: Link to new site, 2: Login URL, 3: Username. */
			__( '%1$s is your new site. <a href="%2$s">Log in</a> as &#8220;%3$s&#8221; using your existing password.' ),
			sprintf(
				'<a href="%s">%s</a>',
				esc_url( $home_url ),
				untrailingslashit( $domain . $path )
			),
			esc_url( $login_url ),
			$user_name
		);
		?>
	</p>
	<?php
	/**
	 * Fires when the site or user sign-up process is complete.
	 *
	 * @since 3.0.0
	 */
	do_action( 'signup_finished' );
}

/**
 * Setup the new user signup process
 *
 * @since MU (3.0.0)
 *
 * @param string          $user_name  The username.
 * @param string          $user_email The user's email.
 * @param WP_Error|string $errors     A WP_Error object containing existing errors. Defaults to empty string.
 */
function signup_user( $user_name = '', $user_email = '', $errors = '' ) {
	global $active_signup;

	if ( ! is_wp_error( $errors ) ) {
		$errors = new WP_Error();
	}

	$signup_for = isset( $_POST['signup_for'] ) ? esc_html( $_POST['signup_for'] ) : 'blog';

	$signup_user_defaults = array(
		'user_name'  => $user_name,
		'user_email' => $user_email,
		'errors'     => $errors,
	);

	/**
	 * Filters the default user variables used on the user sign-up form.
	 *
	 * @since 3.0.0
	 *
	 * @param array $signup_user_defaults {
	 *     An array of default user variables.
	 *
	 *     @type string   $user_name  The user username.
	 *     @type string   $user_email The user email address.
	 *     @type WP_Error $errors     A WP_Error object with possible errors relevant to the sign-up user.
	 * }
	 */
	$filtered_results = apply_filters( 'signup_user_init', $signup_user_defaults );
	$user_name        = $filtered_results['user_name'];
	$user_email       = $filtered_results['user_email'];
	$errors           = $filtered_results['errors'];

	?>

	<h2>
	<?php
		/* translators: %s: Name of the network. */
		printf( __( 'Get your own %s account in seconds' ), get_network()->site_name );
	?>
	</h2>
	<form id="setupform" method="post" action="wp-signup.php" novalidate="novalidate">
		<input type="hidden" name="stage" value="validate-user-signup" />
		<?php
		/** This action is documented in wp-signup.php */
		do_action( 'signup_hidden_fields', 'validate-user' );
		?>
		<?php show_user_form( $user_name, $user_email, $errors ); ?>

		<p>
		<?php if ( 'blog' === $active_signup ) { ?>
			<input id="signupblog" type="hidden" name="signup_for" value="blog" />
		<?php } elseif ( 'user' === $active_signup ) { ?>
			<input id="signupblog" type="hidden" name="signup_for" value="user" />
		<?php } else { ?>
			<input id="signupblog" type="radio" name="signup_for" value="blog" <?php checked( $signup_for, 'blog' ); ?> />
			<label class="checkbox" for="signupblog"><?php _e( 'Gimme a site!' ); ?></label>
			<br />
			<input id="signupuser" type="radio" name="signup_for" value="user" <?php checked( $signup_for, 'user' ); ?> />
			<label class="checkbox" for="signupuser"><?php _e( 'Just a username, please.' ); ?></label>
		<?php } ?>
		</p>

		<p class="submit"><input type="submit" name="submit" class="submit" value="<?php esc_attr_e( 'Next' ); ?>" /></p>
	</form>
	<?php
}

/**
 * Validate the new user signup
 *
 * @since MU (3.0.0)
 *
 * @return bool True if new user signup was validated, false if error
 */
function validate_user_signup() {
	$result     = validate_user_form();
	$user_name  = $result['user_name'];
	$user_email = $result['user_email'];
	$errors     = $result['errors'];

	if ( $errors->has_errors() ) {
		signup_user( $user_name, $user_email, $errors );
		return false;
	}

	if ( 'blog' == $_POST['signup_for'] ) {
		signup_blog( $user_name, $user_email );
		return false;
	}

	/** This filter is documented in wp-signup.php */
	wpmu_signup_user( $user_name, $user_email, apply_filters( 'add_signup_meta', array() ) );

	confirm_user_signup( $user_name, $user_email );
	return true;
}

/**
 * New user signup confirmation
 *
 * @since MU (3.0.0)
 *
 * @param string $user_name The username
 * @param string $user_email The user's email address
 */
function confirm_user_signup( $user_name, $user_email ) {
	?>
	<h2>
	<?php
	/* translators: %s: Username. */
	printf( __( '%s is your new username' ), $user_name )
	?>
	</h2>
	<p><?php _e( 'But, before you can start using your new username, <strong>you must activate it</strong>.' ); ?></p>
	<p>
	<?php
	/* translators: %s: Email address. */
	printf( __( 'Check your inbox at %s and click the link given.' ), '<strong>' . $user_email . '</strong>' );
	?>
	</p>
	<p><?php _e( 'If you do not activate your username within two days, you will have to sign up again.' ); ?></p>
	<?php
	/** This action is documented in wp-signup.php */
	do_action( 'signup_finished' );
}

/**
 * Setup the new site signup
 *
 * @since MU (3.0.0)
 *
 * @param string          $user_name  The username.
 * @param string          $user_email The user's email address.
 * @param string          $blogname   The site name.
 * @param string          $blog_title The site title.
 * @param WP_Error|string $errors     A WP_Error object containing existing errors. Defaults to empty string.
 */
function signup_blog( $user_name = '', $user_email = '', $blogname = '', $blog_title = '', $errors = '' ) {
	if ( ! is_wp_error( $errors ) ) {
		$errors = new WP_Error();
	}

	$signup_blog_defaults = array(
		'user_name'  => $user_name,
		'user_email' => $user_email,
		'blogname'   => $blogname,
		'blog_title' => $blog_title,
		'errors'     => $errors,
	);

	/**
	 * Filters the default site creation variables for the site sign-up form.
	 *
	 * @since 3.0.0
	 *
	 * @param array $signup_blog_defaults {
	 *     An array of default site creation variables.
	 *
	 *     @type string   $user_name  The user username.
	 *     @type string   $user_email The user email address.
	 *     @type string   $blogname   The blogname.
	 *     @type string   $blog_title The title of the site.
	 *     @type WP_Error $errors     A WP_Error object with possible errors relevant to new site creation variables.
	 * }
	 */
	$filtered_results = apply_filters( 'signup_blog_init', $signup_blog_defaults );

	$user_name  = $filtered_results['user_name'];
	$user_email = $filtered_results['user_email'];
	$blogname   = $filtered_results['blogname'];
	$blog_title = $filtered_results['blog_title'];
	$errors     = $filtered_results['errors'];

	if ( empty( $blogname ) ) {
		$blogname = $user_name;
	}
	?>
	<form id="setupform" method="post" action="wp-signup.php">
		<input type="hidden" name="stage" value="validate-blog-signup" />
		<input type="hidden" name="user_name" value="<?php echo esc_attr( $user_name ); ?>" />
		<input type="hidden" name="user_email" value="<?php echo esc_attr( $user_email ); ?>" />
		<?php
		/** This action is documented in wp-signup.php */
		do_action( 'signup_hidden_fields', 'validate-site' );
		?>
		<?php show_blog_form( $blogname, $blog_title, $errors ); ?>
		<p class="submit"><input type="submit" name="submit" class="submit" value="<?php esc_attr_e( 'Signup' ); ?>" /></p>
	</form>
	<?php
}

/**
 * Validate new site signup
 *
 * @since MU (3.0.0)
 *
 * @return bool True if the site signup was validated, false if error
 */
function validate_blog_signup() {
	// Re-validate user info.
	$user_result = wpmu_validate_user_signup( $_POST['user_name'], $_POST['user_email'] );
	$user_name   = $user_result['user_name'];
	$user_email  = $user_result['user_email'];
	$user_errors = $user_result['errors'];

	if ( $user_errors->has_errors() ) {
		signup_user( $user_name, $user_email, $user_errors );
		return false;
	}

	$result     = wpmu_validate_blog_signup( $_POST['blogname'], $_POST['blog_title'] );
	$domain     = $result['domain'];
	$path       = $result['path'];
	$blogname   = $result['blogname'];
	$blog_title = $result['blog_title'];
	$errors     = $result['errors'];

	if ( $errors->has_errors() ) {
		signup_blog( $user_name, $user_email, $blogname, $blog_title, $errors );
		return false;
	}

	$public      = (int) $_POST['blog_public'];
	$signup_meta = array(
		'lang_id' => 1,
		'public'  => $public,
	);

	// Handle the language setting for the new site.
	if ( ! empty( $_POST['WPLANG'] ) ) {

		$languages = signup_get_available_languages();

		if ( in_array( $_POST['WPLANG'], $languages ) ) {
			$language = wp_unslash( sanitize_text_field( $_POST['WPLANG'] ) );

			if ( $language ) {
				$signup_meta['WPLANG'] = $language;
			}
		}
	}

	/** This filter is documented in wp-signup.php */
	$meta = apply_filters( 'add_signup_meta', $signup_meta );

	wpmu_signup_blog( $domain, $path, $blog_title, $user_name, $user_email, $meta );
	confirm_blog_signup( $domain, $path, $blog_title, $user_name, $user_email, $meta );
	return true;
}

/**
 * New site signup confirmation
 *
 * @since MU (3.0.0)
 *
 * @param string $domain The domain URL
 * @param string $path The site root path
 * @param string $blog_title The new site title
 * @param string $user_name The user's username
 * @param string $user_email The user's email address
 * @param array $meta Any additional meta from the {@see 'add_signup_meta'} filter in validate_blog_signup()
 */
function confirm_blog_signup( $domain, $path, $blog_title, $user_name = '', $user_email = '', $meta = array() ) {
	?>
	<h2>
	<?php
	/* translators: %s: Site address. */
	printf( __( 'Congratulations! Your new site, %s, is almost ready.' ), "<a href='http://{$domain}{$path}'>{$blog_title}</a>" )
	?>
	</h2>

	<p><?php _e( 'But, before you can start using your site, <strong>you must activate it</strong>.' ); ?></p>
	<p>
	<?php
	/* translators: %s: Email address. */
	printf( __( 'Check your inbox at %s and click the link given.' ), '<strong>' . $user_email . '</strong>' );
	?>
	</p>
	<p><?php _e( 'If you do not activate your site within two days, you will have to sign up again.' ); ?></p>
	<h2><?php _e( 'Still waiting for your email?' ); ?></h2>
	<p>
		<?php _e( 'If you haven&#8217;t received your email yet, there are a number of things you can do:' ); ?>
		<ul id="noemail-tips">
			<li><p><strong><?php _e( 'Wait a little longer. Sometimes delivery of email can be delayed by processes outside of our control.' ); ?></strong></p></li>
			<li><p><?php _e( 'Check the junk or spam folder of your email client. Sometime emails wind up there by mistake.' ); ?></p></li>
			<li>
			<?php
				/* translators: %s: Email address. */
				printf( __( 'Have you entered your email correctly? You have entered %s, if it&#8217;s incorrect, you will not receive your email.' ), $user_email );
			?>
			</li>
		</ul>
	</p>
	<?php
	/** This action is documented in wp-signup.php */
	do_action( 'signup_finished' );
}

/**
 * Retrieves languages available during the site/user signup process.
 *
 * @since 4.4.0
 *
 * @see get_available_languages()
 *
 * @return array List of available languages.
 */
function signup_get_available_languages() {
	/**
	 * Filters the list of available languages for front-end site signups.
	 *
	 * Passing an empty array to this hook will disable output of the setting on the
	 * signup form, and the default language will be used when creating the site.
	 *
	 * Languages not already installed will be stripped.
	 *
	 * @since 4.4.0
	 *
	 * @param array $available_languages Available languages.
	 */
	$languages = (array) apply_filters( 'signup_get_available_languages', get_available_languages() );

	/*
	 * Strip any non-installed languages and return.
	 *
	 * Re-call get_available_languages() here in case a language pack was installed
	 * in a callback hooked to the 'signup_get_available_languages' filter before this point.
	 */
	return array_intersect_assoc( $languages, get_available_languages() );
}

// Main
$active_signup = get_site_option( 'registration', 'none' );

/**
 * Filters the type of site sign-up.
 *
 * @since 3.0.0
 *
 * @param string $active_signup String that returns registration type. The value can be
 *                              'all', 'none', 'blog', or 'user'.
 */
$active_signup = apply_filters( 'wpmu_active_signup', $active_signup );

if ( current_user_can( 'manage_network' ) ) {
	echo '<div class="mu_alert">';
	_e( 'Greetings Network Administrator!' );
	echo ' ';

	switch ( $active_signup ) {
		case 'none':
			_e( 'The network currently disallows registrations.' );
			break;
		case 'blog':
			_e( 'The network currently allows site registrations.' );
			break;
		case 'user':
			_e( 'The network currently allows user registrations.' );
			break;
		default:
			_e( 'The network currently allows both site and user registrations.' );
			break;
	}

	echo ' ';

	/* translators: %s: URL to Network Settings screen. */
	printf( __( 'To change or disable registration go to your <a href="%s">Options page</a>.' ), esc_url( network_admin_url( 'settings.php' ) ) );
	echo '</div>';
}

$newblogname = isset( $_GET['new'] ) ? strtolower( preg_replace( '/^-|-$|[^-a-zA-Z0-9]/', '', $_GET['new'] ) ) : null;

$current_user = wp_get_current_user();
if ( 'none' === $active_signup ) {
	_e( 'Registration has been disabled.' );
} elseif ( 'blog' === $active_signup && ! is_user_logged_in() ) {
	$login_url = wp_login_url( network_site_url( 'wp-signup.php' ) );
	/* translators: %s: Login URL. */
	printf( __( 'You must first <a href="%s">log in</a>, and then you can create a new site.' ), $login_url );
} else {
	$stage = isset( $_POST['stage'] ) ? $_POST['stage'] : 'default';
	switch ( $stage ) {
		case 'validate-user-signup':
			if ( 'all' === $active_signup
				|| ( 'blog' === $_POST['signup_for'] && 'blog' === $active_signup )
				|| ( 'user' === $_POST['signup_for'] && 'user' === $active_signup )
			) {
				validate_user_signup();
			} else {
				_e( 'User registration has been disabled.' );
			}
			break;
		case 'validate-blog-signup':
			if ( 'all' === $active_signup || 'blog' === $active_signup ) {
				validate_blog_signup();
			} else {
				_e( 'Site registration has been disabled.' );
			}
			break;
		case 'gimmeanotherblog':
			validate_another_blog_signup();
			break;
		case 'default':
		default:
			$user_email = isset( $_POST['user_email'] ) ? $_POST['user_email'] : '';
			/**
			 * Fires when the site sign-up form is sent.
			 *
			 * @since 3.0.0
			 */
			do_action( 'preprocess_signup_form' );
			if ( is_user_logged_in() && ( 'all' === $active_signup || 'blog' === $active_signup ) ) {
				signup_another_blog( $newblogname );
			} elseif ( ! is_user_logged_in() && ( 'all' === $active_signup || 'user' === $active_signup ) ) {
				signup_user( $newblogname, $user_email );
			} elseif ( ! is_user_logged_in() && ( 'blog' === $active_signup ) ) {
				_e( 'Sorry, new registrations are not allowed at this time.' );
			} else {
				_e( 'You are logged in already. No need to register again!' );
			}

			if ( $newblogname ) {
				$newblog = get_blogaddress_by_name( $newblogname );

				if ( 'blog' === $active_signup || 'all' === $active_signup ) {
					printf(
						/* translators: %s: Site address. */
						'<p><em>' . __( 'The site you were looking for, %s, does not exist, but you can create it now!' ) . '</em></p>',
						'<strong>' . $newblog . '</strong>'
					);
				} else {
					printf(
						/* translators: %s: Site address. */
						'<p><em>' . __( 'The site you were looking for, %s, does not exist.' ) . '</em></p>',
						'<strong>' . $newblog . '</strong>'
					);
				}
			}
			break;
	}
}
?>
</div>
</div>
<?php
/**
 * Fires after the sign-up forms, before wp_footer.
 *
 * @since 3.0.0
 */
do_action( 'after_signup_form' );
?>

<?php
get_footer( 'wp-signup' );
