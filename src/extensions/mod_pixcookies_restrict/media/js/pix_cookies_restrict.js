/**
 * @package   ShackAnalytics-Pro
 * @contact   www.joomlashack.com, help@joomlashack.com
 * @copyright 2003-2017 You Rock AB All Rights Reserved.
 * @copyright 2018-2020 Joomlashack.com. All rights reserved
 * @license   http://www.gnu.org/licenses/gpl.html GNU/GPL
 *
 * This file is part of ShackAnalytics-Pro.
 *
 * ShackAnalytics-Pro is free software: you can redistribute it and/or modify
 * it under the terms of the GNU General Public License as published by
 * the Free Software Foundation, either version 2 of the License, or
 * (at your option) any later version.
 *
 * ShackAnalytics-Pro is distributed in the hope that it will be useful,
 * but WITHOUT ANY WARRANTY; without even the implied warranty of
 * MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
 * GNU General Public License for more details.
 *
 * You should have received a copy of the GNU General Public License
 * along with ShackAnalytics-Pro.  If not, see <http://www.gnu.org/licenses/>.
 */

var pixCookieRestrict = {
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
    },

    clearLocalStorage: function() {
        try {
            if (localStorage)
                localStorage.clear();
            if (sessionStorage)
                sessionStorage.clear();
        } catch (Exception) {
        }
    },

    runCookiesCleaner: function() {
        var pixCookieRestrictIsAllow = Cookie.read('pixCookieRestrictIsAllow');
        if (pixCookieRestrictIsAllow != '1') {
            setTimeout(pixCookieRestrict.runCookiesCleaner, 100);
            pixCookieRestrict.clearCookies();
            pixCookieRestrict.clearLocalStorage();
        }
    }
};

window.addEvent('domready', function() {
    if (pixCookieRestrict_isCookiesDeleteJs) {
        pixCookieRestrict.runCookiesCleaner();
    }
});

if (!String.prototype.trim) {
    String.prototype.trim = function() {
        return this.replace(/^\s+|\s+$/g, '');
    };
}

