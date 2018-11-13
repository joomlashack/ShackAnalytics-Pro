/**
 * @contact        Joomlashack <help@joomlashack.com>
 * @link            https://www.joomlashack.com
 * @copyright    Copyright © You Rock AB 2003-2017 All Rights Reserved.
 * @copyright    Copyright © Joomlashack 2018 All Rights Reserved.
 * @license        GNU General Public License version 2 or later; see LICENSE.txt
 */

var pixCookieRestrict = {

    /*doCookiesAllow: function(){
        Cookie.write('pixCookieRestrictIsAllow', '1', {duration: pixCookieRestrict_days_to_keep_cookie});
        location.reload(true);
    },//doCookiesAllow
    */

    clearCookies: function() {
        var cookiesStr = document.cookie;
        if (cookiesStr.length) {
            var cookiesList = cookiesStr.split(';');
            cookiesList.each(function(cookie) {
                var cookiename = cookie.replace(/=.*/, '');
                if (pixCookieRestrict_excludeFromDelList.indexOf(cookiename.trim()) == -1) {
                    Cookie.dispose(cookiename);
                }
            });
        }
    },//ClearCookies

    clearLocalStorage: function() {
        try {
            if (localStorage)
                localStorage.clear();
            if (sessionStorage)
                sessionStorage.clear();
        }
        catch (Exception) {
        }
    },

    runCookiesCleaner: function() {
        var pixCookieRestrictIsAllow = Cookie.read('pixCookieRestrictIsAllow');
        if (pixCookieRestrictIsAllow != '1') {
            setTimeout(pixCookieRestrict.runCookiesCleaner, 100);
            pixCookieRestrict.clearCookies();
            pixCookieRestrict.clearLocalStorage();
        }
    }//runCookiesCleaner
};//cookieRestrict end

window.addEvent('domready', function() {
    //$$('.pix_cookies_restrict_btn').addEvent('click', pixCookieRestrict.doCookiesAllow);
    if (pixCookieRestrict_isCookiesDeleteJs) {
        pixCookieRestrict.runCookiesCleaner();
    }
});

if (!String.prototype.trim) {
    String.prototype.trim = function() {
        return this.replace(/^\s+|\s+$/g, '');
    };
}

