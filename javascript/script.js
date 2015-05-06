var marcap = '';
var capaActiva = null;

function abreCapa ( link ) {
    if ( capaActiva != null ) {
        closeCap ( 'cap-' + capaActiva );
    }

    var capa = document.createElement ( 'div' );
    capa.id = 'cap-' + link.id;

    capa.onmouseover = function () {
        window.clearTimeout ( tt );
        capaActiva = link.id;
    }
    capa.onmouseout = function () {
        cierraCapa ( link );
    }

    capa.className = 'capa-menu';
    capa.innerHTML = objMenu[link.id];

    var posicionLink = getPos ( link );
    capa.style.left = posicionLink.left + 'px';
    capa.style.top = ( posicionLink.top + link.offsetHeight ) + 2 + 'px';

    obtenerBody ().appendChild ( capa );
    heightMenu[link.id] = capa.offsetHeight;
    capa.style.height = '10px';

    ss = window.setInterval ( "despliegaMenu()", 1 );
    window.clearTimeout ( tt );
    capaActiva = link.id;
}
var ss = null;
var tt = null;


function cierraCapa ( link ) {
    tt = window.setTimeout ( "cerrandoCapa()", 100 );
}

function cerrandoCapa () {
    if ( capaActiva != null ) {
        var idCapa = 'cap-' + capaActiva;
        var capa = get ( idCapa );
        obtenerBody ().removeChild ( capa );
        capaActiva = null;
    }
}
function closeCap ( capa ) {
    var capa = getObj ( capa );
    obtenerBody ().removeChild ( capa );
    capaActiva = null;
}

function obtenerBody () {
    return document.getElementsByTagName ( 'body' )[0];
}

function get ( id ) {
    return document.getElementById ( id );
}
function getObj ( obj ) {
    if ( typeof obj == 'string' )
        obj = get ( obj );

    return obj;
}
/* Devuelve la posiciòn del objeto */
function getPos ( element ) {
    element = getObj ( element );

    if ( !element )
        return { top: 0, left: 0 };

    var y = 0;
    var x = 0;

    while ( element.offsetParent ) {
        x += element.offsetLeft;
        y += element.offsetTop;
        element = element.offsetParent;
    }

    return { left: x, top: y };
}

function MM_swapImgRestore () { //v3.0
    var i, x, a = document.MM_sr;
    for ( i = 0; a && i < a.length && ( x = a[i] ) && x.oSrc; i++ )
        x.src = x.oSrc;
}
function MM_preloadImages () { //v3.0
    var d = document;
    if ( d.images ) {
        if ( !d.MM_p )
            d.MM_p = new Array ();
        var i, j = d.MM_p.length, a = MM_preloadImages.arguments;
        for ( i = 0; i < a.length; i++ )
            if ( a[i].indexOf ( "#" ) != 0 ) {
                d.MM_p[j] = new Image;
                d.MM_p[j++].src = a[i];
            }
    }
}

function MM_findObj ( n, d ) { //v4.01
    var p, i, x;
    if ( !d )
        d = document;
    if ( ( p = n.indexOf ( "?" ) ) > 0 && parent.frames.length ) {
        d = parent.frames[n.substring ( p + 1 )].document;
        n = n.substring ( 0, p );
    }
    if ( !( x = d[n] ) && d.all )
        x = d.all[n];
    for ( i = 0; !x && i < d.forms.length; i++ )
        x = d.forms[i][n];
    for ( i = 0; !x && d.layers && i < d.layers.length; i++ )
        x = MM_findObj ( n, d.layers[i].document );
    if ( !x && d.getElementById )
        x = d.getElementById ( n );
    return x;
}

function MM_swapImage () { //v3.0
    var i, j = 0, x, a = MM_swapImage.arguments;
    document.MM_sr = new Array;
    for ( i = 0; i < ( a.length - 2 ); i += 3 )
        if ( ( x = MM_findObj ( a[i] ) ) != null ) {
            document.MM_sr[j++] = x;
            if ( !x.oSrc )
                x.oSrc = x.src;
            x.src = a[i + 2];
        }
}

function getFormValues ( fobj ) {
    var str = "";
    var valueArr = null;
    var val = "";
    var cmd = "";

    for ( var i = 0; i < fobj.elements.length; i++ ) {
        switch ( fobj.elements[i].type ) {
            case "text":
                str += fobj.elements[i].name + "=" + escape ( fobj.elements[i].value ) + "&";
                break;
            case "password":
                str += fobj.elements[i].name + "=" + escape ( fobj.elements[i].value ) + "&";
                break;
            case "hidden":
                str += fobj.elements[i].name + "=" + escape ( fobj.elements[i].value ) + "&";
                break;
            case "textarea":
                str += fobj.elements[i].name + "=" + escape ( fobj.elements[i].value ) + "&";
                break;
            case "button":
                str += fobj.elements[i].name + "=" + escape ( fobj.elements[i].value ) + "&";
                break;
            case "image":
                str += fobj.elements[i].name + "=" + escape ( fobj.elements[i].value ) + "&";
                break;
            case "submit":
                str += fobj.elements[i].name + "=" + escape ( fobj.elements[i].value ) + "&";
                break;
            case "reset":
                str += fobj.elements[i].name + "=" + escape ( fobj.elements[i].value ) + "&";
                break;
            case "radio":
                if ( fobj.elements[i].checked == true ) {
                    str += fobj.elements[i].name + "=" + escape ( fobj.elements[i].value ) + "&";
                }
                break;
            case "select-one":
                str += fobj.elements[i].name + "=" + fobj.elements[i].options[fobj.elements[i].selectedIndex].value + "&";
                break;
            case "select-multiple":
                for ( var i1 = 0; i1 < fobj.elements[i].length; i1++ ) {
                    if ( fobj.elements[i].options[i1].selected == true ) {
                        str += fobj.elements[i].name + "[]=" + fobj.elements[i].options[i1].value + "&";
                    }
                }
                break;
            case "checkbox":
                if ( fobj.elements[i].checked == true ) {
                    str += fobj.elements[i].name + "=" + fobj.elements[i].value + "&";
                }
                break;
        }
    }
    str = str.substr ( 0, ( str.length - 1 ) );
    return str;
}

//Ajax
function funcionAjax ( destino, pagina, form ) {
    var rnd = Math.ceil ( ( Math.random () * 12345678 ) * ( Math.random () * 569438 ) );
    if ( form != '' )
        var dataf = getFormValues ( form );
    var tmp = ( pagina.indexOf ( '?' ) > 0 ) ? pagina + "&pid=" + rnd : pagina + "?pid=" + rnd;
    $.ajax ( {
        type: "POST",
        url: tmp,
        cache: false,
        data: dataf,
        success: function ( data, textStatus ) {
            $ ( "#" + destino ).html ( data );
        }
    } );
}

