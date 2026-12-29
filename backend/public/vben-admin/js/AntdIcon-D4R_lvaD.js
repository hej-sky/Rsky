import{B as e,D as t,J as n,L as r,gn as i,k as a,tt as o,vn as s}from"./runtime-core.esm-bundler-BDPWcJCr.js";import{C as c,w as l}from"./useConfigInject-BSGzQ2xE.js";var u=Symbol(`iconContext`),d=function(){return n(u,{prefixCls:s(`anticon`),rootClassName:s(``),csp:s()})};function f(){return!!(typeof window<`u`&&window.document&&window.document.createElement)}var p=`data-vc-order`,m=`vc-icon-key`,h=new Map;function g(){var e=(arguments.length>0&&arguments[0]!==void 0?arguments[0]:{}).mark;return e?e.startsWith(`data-`)?e:`data-${e}`:m}function _(e){return e.attachTo?e.attachTo:document.querySelector(`head`)||document.body}function v(e){return Array.from((h.get(e)||e).children).filter(function(e){return e.tagName===`STYLE`})}function y(e){var t=arguments.length>1&&arguments[1]!==void 0?arguments[1]:{};if(!f())return null;var n=t.csp,r=t.prepend,i=document.createElement(`style`);i.setAttribute(p,r===`queue`?`prependQueue`:r?`prepend`:`append`),n&&n.nonce&&(i.nonce=n.nonce),i.innerHTML=e;var a=_(t),o=a.firstChild;if(r){if(r===`queue`){var s=v(a).filter(function(e){return[`prepend`,`prependQueue`].includes(e.getAttribute(p))});if(s.length)return a.insertBefore(i,s[s.length-1].nextSibling),i}a.insertBefore(i,o)}else a.appendChild(i);return i}function b(e,t){var n=h.get(e);if(!n||!function(e,t){return e&&e.contains?e.contains(t):!1}(document,n)){var r=y(``,t),i=r.parentNode;h.set(e,i),e.removeChild(r)}}function x(e,t){var n=arguments.length>2&&arguments[2]!==void 0?arguments[2]:{};b(_(n),n);var r=function(e){var t=arguments.length>1&&arguments[1]!==void 0?arguments[1]:{};return v(_(t)).find(function(n){return n.getAttribute(g(t))===e})}(t,n);if(r)return n.csp&&n.csp.nonce&&r.nonce!==n.csp.nonce&&(r.nonce=n.csp.nonce),r.innerHTML!==e&&(r.innerHTML=e),r;var i=y(e,n);return i.setAttribute(g(n),t),i}function S(e){for(var t=1;t<arguments.length;t++){var n=arguments[t]==null?{}:Object(arguments[t]),r=Object.keys(n);typeof Object.getOwnPropertySymbols==`function`&&(r=r.concat(Object.getOwnPropertySymbols(n).filter(function(e){return Object.getOwnPropertyDescriptor(n,e).enumerable}))),r.forEach(function(t){C(e,t,n[t])})}return e}function C(e,t,n){return t in e?Object.defineProperty(e,t,{value:n,enumerable:!0,configurable:!0,writable:!0}):e[t]=n,e}function w(e){return typeof e==`object`&&typeof e.name==`string`&&typeof e.theme==`string`&&(typeof e.icon==`object`||typeof e.icon==`function`)}function T(t,n,r){return r?e(t.tag,S({key:n},r,t.attrs),(t.children||[]).map(function(e,r){return T(e,`${n}-${t.tag}-${r}`)})):e(t.tag,S({key:n},t.attrs),(t.children||[]).map(function(e,r){return T(e,`${n}-${t.tag}-${r}`)}))}function E(e){return l(e)[0]}function D(e){return e?Array.isArray(e)?e:[e]:[]}var O=`
.anticon {
  display: inline-block;
  color: inherit;
  font-style: normal;
  line-height: 0;
  text-align: center;
  text-transform: none;
  vertical-align: -0.125em;
  text-rendering: optimizeLegibility;
  -webkit-font-smoothing: antialiased;
  -moz-osx-font-smoothing: grayscale;
}

.anticon > * {
  line-height: 1;
}

.anticon svg {
  display: inline-block;
}

.anticon::before {
  display: none;
}

.anticon .anticon-icon {
  display: block;
}

.anticon[tabindex] {
  cursor: pointer;
}

.anticon-spin::before,
.anticon-spin {
  display: inline-block;
  -webkit-animation: loadingCircle 1s infinite linear;
  animation: loadingCircle 1s infinite linear;
}

@-webkit-keyframes loadingCircle {
  100% {
    -webkit-transform: rotate(360deg);
    transform: rotate(360deg);
  }
}

@keyframes loadingCircle {
  100% {
    -webkit-transform: rotate(360deg);
    transform: rotate(360deg);
  }
}
`;function k(e){return e&&e.getRootNode&&e.getRootNode()}var A=function(){var e=d(),t=e.prefixCls,n=e.csp,i=r(),a=O;t&&(a=a.replace(/anticon/g,t.value)),o(function(){if(f()){var e=function(e){return function(e){return f()?k(e)instanceof ShadowRoot:!1}(e)?k(e):null}(i.vnode.el);x(a,`@ant-design-vue-icons`,{prepend:!0,csp:n.value,attachTo:e})}})},j=[`icon`,`primaryColor`,`secondaryColor`];function M(e,t){if(e==null)return{};var n=N(e,t),r,i;if(Object.getOwnPropertySymbols){var a=Object.getOwnPropertySymbols(e);for(i=0;i<a.length;i++)r=a[i],t.indexOf(r)>=0||Object.prototype.propertyIsEnumerable.call(e,r)&&(n[r]=e[r])}return n}function N(e,t){if(e==null)return{};for(var n={},r=Object.keys(e),i,a=0;a<r.length;a++)i=r[a],t.indexOf(i)>=0||(n[i]=e[i]);return n}function P(e){for(var t=1;t<arguments.length;t++){var n=arguments[t]==null?{}:Object(arguments[t]),r=Object.keys(n);typeof Object.getOwnPropertySymbols==`function`&&(r=r.concat(Object.getOwnPropertySymbols(n).filter(function(e){return Object.getOwnPropertyDescriptor(n,e).enumerable}))),r.forEach(function(t){F(e,t,n[t])})}return e}function F(e,t,n){return t in e?Object.defineProperty(e,t,{value:n,enumerable:!0,configurable:!0,writable:!0}):e[t]=n,e}var I=i({primaryColor:`#333`,secondaryColor:`#E6E6E6`,calculated:!1}),L=function(e,t){var n=P({},e,t.attrs),r=n.icon,i=n.primaryColor,a=n.secondaryColor,o=M(n,j),s=I;if(i&&(s={primaryColor:i,secondaryColor:a||E(i)}),function(e,t){`${t}`}(w(r),`icon should be icon definiton, but got ${r}`),!w(r))return null;var c=r;return c&&typeof c.icon==`function`&&(c=P({},c,{icon:c.icon(s.primaryColor,s.secondaryColor)})),T(c.icon,`svg-${c.name}`,P({},o,{"data-icon":c.name,width:`1em`,height:`1em`,fill:`currentColor`,"aria-hidden":`true`}))};L.props={icon:Object,primaryColor:String,secondaryColor:String,focusable:String},L.inheritAttrs=!1,L.displayName=`IconBase`,L.getTwoToneColors=function(){return P({},I)},L.setTwoToneColors=function(e){var t=e.primaryColor,n=e.secondaryColor;I.primaryColor=t,I.secondaryColor=n||E(t),I.calculated=!!n};function R(e,t){return function(e){if(Array.isArray(e))return e}(e)||V(e,t)||z(e,t)||function(){throw TypeError(`Invalid attempt to destructure non-iterable instance.
In order to be iterable, non-array objects must have a [Symbol.iterator]() method.`)}()}function z(e,t){if(e){if(typeof e==`string`)return B(e,t);var n=Object.prototype.toString.call(e).slice(8,-1);if(n===`Object`&&e.constructor&&(n=e.constructor.name),n===`Map`||n===`Set`)return Array.from(e);if(n===`Arguments`||/^(?:Ui|I)nt(?:8|16|32)(?:Clamped)?Array$/.test(n))return B(e,t)}}function B(e,t){(t==null||t>e.length)&&(t=e.length);for(var n=0,r=Array(t);n<t;n++)r[n]=e[n];return r}function V(e,t){var n=e==null?null:typeof Symbol<`u`&&e[Symbol.iterator]||e[`@@iterator`];if(n!=null){var r=[],i=!0,a=!1,o,s;try{for(n=n.call(e);!(i=(o=n.next()).done)&&(r.push(o.value),!(t&&r.length===t));i=!0);}catch(e){a=!0,s=e}finally{try{!i&&n.return!=null&&n.return()}finally{if(a)throw s}}return r}}function H(e){var t=R(D(e),2),n=t[0],r=t[1];return L.setTwoToneColors({primaryColor:n,secondaryColor:r})}var U=a({name:`InsertStyles`,setup:function(){return A(),function(){return null}}}),W=[`class`,`icon`,`spin`,`rotate`,`tabindex`,`twoToneColor`,`onClick`];function G(e,t){return function(e){if(Array.isArray(e))return e}(e)||J(e,t)||K(e,t)||function(){throw TypeError(`Invalid attempt to destructure non-iterable instance.
In order to be iterable, non-array objects must have a [Symbol.iterator]() method.`)}()}function K(e,t){if(e){if(typeof e==`string`)return q(e,t);var n=Object.prototype.toString.call(e).slice(8,-1);if(n===`Object`&&e.constructor&&(n=e.constructor.name),n===`Map`||n===`Set`)return Array.from(e);if(n===`Arguments`||/^(?:Ui|I)nt(?:8|16|32)(?:Clamped)?Array$/.test(n))return q(e,t)}}function q(e,t){(t==null||t>e.length)&&(t=e.length);for(var n=0,r=Array(t);n<t;n++)r[n]=e[n];return r}function J(e,t){var n=e==null?null:typeof Symbol<`u`&&e[Symbol.iterator]||e[`@@iterator`];if(n!=null){var r=[],i=!0,a=!1,o,s;try{for(n=n.call(e);!(i=(o=n.next()).done)&&(r.push(o.value),!(t&&r.length===t));i=!0);}catch(e){a=!0,s=e}finally{try{!i&&n.return!=null&&n.return()}finally{if(a)throw s}}return r}}function Y(e){for(var t=1;t<arguments.length;t++){var n=arguments[t]==null?{}:Object(arguments[t]),r=Object.keys(n);typeof Object.getOwnPropertySymbols==`function`&&(r=r.concat(Object.getOwnPropertySymbols(n).filter(function(e){return Object.getOwnPropertyDescriptor(n,e).enumerable}))),r.forEach(function(t){X(e,t,n[t])})}return e}function X(e,t,n){return t in e?Object.defineProperty(e,t,{value:n,enumerable:!0,configurable:!0,writable:!0}):e[t]=n,e}function Z(e,t){if(e==null)return{};var n=Q(e,t),r,i;if(Object.getOwnPropertySymbols){var a=Object.getOwnPropertySymbols(e);for(i=0;i<a.length;i++)r=a[i],t.indexOf(r)>=0||Object.prototype.propertyIsEnumerable.call(e,r)&&(n[r]=e[r])}return n}function Q(e,t){if(e==null)return{};for(var n={},r=Object.keys(e),i,a=0;a<r.length;a++)i=r[a],t.indexOf(i)>=0||(n[i]=e[i]);return n}H(c.primary);var $=function(e,n){var r,i=Y({},e,n.attrs),a=i.class,o=i.icon,s=i.spin,c=i.rotate,l=i.tabindex,u=i.twoToneColor,f=i.onClick,p=Z(i,W),m=d(),h=m.prefixCls,g=m.rootClassName,_=(r={},X(r,g.value,!!g.value),X(r,h.value,!0),X(r,`${h.value}-${o.name}`,!!o.name),X(r,`${h.value}-spin`,!!s||o.name===`loading`),r),v=l;v===void 0&&f&&(v=-1);var y=c?{msTransform:`rotate(${c}deg)`,transform:`rotate(${c}deg)`}:void 0,b=G(D(u),2),x=b[0],S=b[1];return t(`span`,Y({role:`img`,"aria-label":o.name},p,{onClick:f,class:[_,a],tabindex:v}),[t(L,{icon:o,primaryColor:x,secondaryColor:S,style:y},null),t(U,null,null)])};$.props={spin:Boolean,rotate:Number,icon:Object,twoToneColor:[String,Array]},$.displayName=`AntdIcon`,$.inheritAttrs=!1,$.getTwoToneColor=function(){var e=L.getTwoToneColors();return e.calculated?[e.primaryColor,e.secondaryColor]:e.primaryColor},$.setTwoToneColor=H;export{$ as t};