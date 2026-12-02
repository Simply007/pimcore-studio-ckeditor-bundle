/*! For license information please see __federation_expose_default_export.3e99e175.js.LICENSE.txt */
"use strict";(self.chunk_ckeditor_studio_bundle=self.chunk_ckeditor_studio_bundle||[]).push([["525"],{1020(e,t,i){var o=i(2932),r=Symbol.for("react.element"),l=Symbol.for("react.fragment"),n=Object.prototype.hasOwnProperty,a=o.__SECRET_INTERNALS_DO_NOT_USE_OR_YOU_WILL_BE_FIRED.ReactCurrentOwner,d={key:!0,ref:!0,__self:!0,__source:!0};function s(e,t,i){var o,l={},s=null,c=null;for(o in void 0!==i&&(s=""+i),void 0!==t.key&&(s=""+t.key),void 0!==t.ref&&(c=t.ref),t)n.call(t,o)&&!d.hasOwnProperty(o)&&(l[o]=t[o]);if(e&&e.defaultProps)for(o in t=e.defaultProps)void 0===l[o]&&(l[o]=t[o]);return{$$typeof:r,type:e,key:s,ref:c,props:l,_owner:a.current}}t.Fragment=l,t.jsx=s,t.jsxs=s},4848(e,t,i){e.exports=i(1020)},5068(e,t,i){i.r(t),i.d(t,{CKEditorPlugin:()=>P});var o=i(2977),r=i(4781),l=i(2703),n=i(4848),a=i(2932),d=i(9869),s=i(8267);let c=(0,i(6039).createStyles)(e=>{let{css:t,token:i}=e;return{"sanitizer-notice":t`
      flex-shrink: 0;
      padding: ${i.paddingXXS}px ${i.paddingXS}px;
      font-size: ${i.fontSizeSM}px;
      color: ${i.colorWarningText};
      background-color: ${i.colorWarningBg};
      border-bottom: 1px solid ${i.colorWarningBorder};

      a {
        text-decoration: underline;
      }
    `,editor:t`
      border: 1px solid ${i.colorBorder};
      border-radius: ${i.borderRadius}px;
      min-height: 100px;
      min-width: 200px;
      background-color: ${i.colorBgContainer};
      cursor: text;
      display: flex;
      overflow: hidden;
      flex-direction: column;
      /* Keeps the bottom border off the edge of Studio's scroll container. */
      margin-bottom: ${i.marginXS}px;

      /* Presence list (premium RTC) keeps its height when the editor is capped. */
      > .ckeditor-presence-list {
        flex-shrink: 0;
      }

      /* min-height: 0 lets the flex chain shrink below the content height, so a
         capped wrapper (max-height) scrolls inside the editable while the
         toolbar stays visible. */
      .ck.ck-editor {
        width: 100%;
        display: flex;
        flex-direction: column;
        flex: 1 1 auto;
        min-height: 0;
      }

      .ck.ck-editor__top {
        flex-shrink: 0;
      }

      .ck.ck-editor__main {
        flex: 1 1 auto;
        min-height: 0;
        overflow: auto;
      }

      .ck.ck-toolbar,
      .ck.ck-editor__editable_inline {
        border: none;
      }

      .ck.ck-toolbar {
        border-bottom: 1px solid ${i.colorBorder};
      }

      .ck.ck-editor__editable_inline.ck-read-only {
        background-color: ${i.colorBgContainerDisabled};
        cursor: not-allowed;
      }
    `,"editor-document":t`
      min-height: 100px;
      min-width: 200px;
      cursor: text;
      display: flex;
      overflow: hidden;
      flex-direction: column;

      > .ckeditor-presence-list {
        flex-shrink: 0;
      }

      /* Same shrinkable flex chain as data object fields: an editable with a
         configured height scrolls inside the editing area instead of clipping. */
      .ck.ck-editor {
        width: 100%;
        display: flex;
        flex-direction: column;
        flex: 1 1 auto;
        min-height: 0;
      }

      .ck.ck-editor__top {
        flex-shrink: 0;
      }

      .ck.ck-editor__main {
        flex: 1 1 auto;
        min-height: 0;
        overflow: auto;
      }

      .ck.ck-toolbar {
        border: 1px solid ${i.colorBorder};
        border-top-left-radius: ${i.borderRadius}px;
        border-top-right-radius: ${i.borderRadius}px;
      }

      .ck.ck-editor__editable_inline {
        border-left: 1px solid ${i.colorBorder};
        border-right: 1px solid ${i.colorBorder};
        border-bottom: 1px solid ${i.colorBorder};
        border-bottom-left-radius: ${i.borderRadius}px;
        border-bottom-right-radius: ${i.borderRadius}px;
      }
    `,"editor-inline":t`
      min-width: 200px;
      cursor: text;
      overflow: auto;

      /* The text keeps the page's own typography; only a light frame marks the
         editable area, stronger while focused. */
      .ck.ck-editor__editable_inline {
        padding: 0 ${i.paddingXS}px;
        border: 1px dashed transparent;
        border-radius: ${i.borderRadius}px;
        color: inherit;
        font: inherit;
        background: transparent;
      }

      .ck.ck-editor__editable_inline:hover {
        border-color: ${i.colorBorder};
      }

      .ck.ck-editor__editable_inline.ck-focused {
        border: 1px solid ${i.colorPrimary};
        box-shadow: none;
      }

      .ck.ck-editor__editable_inline.ck-read-only {
        cursor: not-allowed;
      }
    `}});var u=i(8421);let p=e=>!!Array.isArray(e)&&e.includes("application/json");var m=i(5508),f=i(2696),g=i(3842);let b=new Set(["dropped","blocked","not_allowed","attributes_removed"]),h=e=>"object"==typeof e&&null!==e&&"string"==typeof e.feature&&"string"==typeof e.element&&"string"==typeof e.message&&"string"==typeof e.problem&&b.has(e.problem)&&Array.isArray(e.attributes)&&e.attributes.every(e=>"string"==typeof e),y=!1,k=function(e){let t=arguments.length>1&&void 0!==arguments[1]?arguments[1]:console.warn,i=0===e.gaps.length?null:["[CKEditor Studio] Pimcore's wysiwyg sanitizer (pimcore.wysiwyg_sanitizer) removes markup this editor writes, so it is lost on save:",...e.gaps.map(e=>`- ${e.feature}: ${e.message}`),"Usually an application config under framework.html_sanitizer overrides what the editor needs. Run bin/console ckeditor-studio:doctor.",...null!==e.docsUrl?[`How to fix it: ${e.docsUrl}`]:[]].join("\n");return!y&&null!==i&&(y=!0,t(i),!0)},v=["undo","redo","|","heading","|","bold","italic","underline","|","alignment","|","bulletedList","numberedList","outdent","indent","|","blockQuote","link","insertTable","|","sourceEditing","fullscreen"],w={},_=()=>{var e,t,i,o,l,n,a,d,s,c,u,p,m;let f,g=r.appConfig.ckeditorStudio??{},b="string"==typeof g.licenseKey&&""!==g.licenseKey?g.licenseKey:null;return{licenseKey:b??"GPL",hasLicenseKey:null!==b,toolbar:Array.isArray(f=g.toolbar)&&f.length>0&&f.every(e=>"string"==typeof e)?g.toolbar:v,sanitizer:"object"!=typeof(m=g.sanitizer)||null===m?{gaps:[],docsUrl:null}:{gaps:Array.isArray(m.gaps)?m.gaps.filter(h):[],docsUrl:"string"==typeof m.docsUrl&&""!==m.docsUrl?m.docsUrl:null},premium:{ai:{enabled:(null==(t=g.premium)||null==(e=t.ai)?void 0:e.enabled)===!0,config:(null==(o=g.premium)||null==(i=o.ai)?void 0:i.config)??w,container:(null==(n=g.premium)||null==(l=n.ai)?void 0:l.container)==="overlay"?"overlay":"sidebar"},realtimeCollaboration:{enabled:(null==(d=g.premium)||null==(a=d.realtimeCollaboration)?void 0:a.enabled)===!0,tokenUrl:(null==(c=g.premium)||null==(s=c.realtimeCollaboration)?void 0:s.tokenUrl)??null,webSocketUrl:(null==(p=g.premium)||null==(u=p.realtimeCollaboration)?void 0:u.webSocketUrl)??null}}}},x=e=>"object"==typeof e&&null!==e&&!Array.isArray(e),C=(e,t)=>{let i=x(e)?{...e}:{},o=x(i.attributes)?{...i.attributes}:{};return o.pimcore_id=t.id,void 0!==t.type?o.pimcore_type=t.type:delete o.pimcore_type,{...i,attributes:o}},$=Object.freeze({plugins:[],config:{},realtimeCollaborationActive:!1,toolbarItems:[]}),A="[ckeditor-studio-bundle]",S=async(e,t)=>{let{ai:o,realtimeCollaboration:r}=e.premium,[l]=await Promise.all([i.e("399").then(i.t.bind(i,146,23)),Promise.all([i.e("29"),i.e("595")]).then(i.bind(i,7806))]),n={plugins:[],config:{},realtimeCollaborationActive:!1,toolbarItems:[]},a={};null!==r.tokenUrl&&""!==r.tokenUrl&&(a.tokenUrl=r.tokenUrl),null!==r.webSocketUrl&&""!==r.webSocketUrl&&(a.webSocketUrl=r.webSocketUrl),(void 0!==a.tokenUrl||void 0!==a.webSocketUrl)&&(n.config.cloudServices=a);let d=o.enabled&&null!==t.element&&void 0!==t.element&&null!==t.anchor&&void 0!==t.anchor;if(o.enabled&&(n.toolbarItems.push("toggleAi","aiQuickActions"),void 0===a.tokenUrl&&console.warn(`${A} ckeditor_studio.premium.ai is enabled without a Cloud Services token endpoint (ckeditor_studio.premium.realtime_collaboration.token_url, used for AI authentication even when the realtime_collaboration gate is off). The AI features will not reach the AI service unless premium.ai.config provides its own authentication (for example a legacy AI Assistant adapter).`),null!==t.root&&void 0!==t.root&&(n.config.root={title:t.root.title,description:t.root.description})),d){let d=t.element,{acquireSharedContext:s}=await i.e("199").then(i.bind(i,5306)),c=s(l,{key:`pimcore-${d.type}-${d.id}`,anchor:t.anchor,licenseKey:e.licenseKey,cloudServices:a,aiConfig:o.config,container:o.container,presence:r.enabled&&void 0!==a.tokenUrl&&void 0!==a.webSocketUrl});n.release=c.release;try{n.config.context=await c.contextPromise}catch(e){throw c.release(),e}n.plugins.push(l.AIEditorIntegration,l.AIQuickActions)}else o.enabled&&(n.plugins.push(l.AIEditorIntegration,l.AIChat,l.AIChatShortcuts,l.AIQuickActions,l.AIReviewMode,l.AITranslate),n.config.ai={container:{type:"overlay"},...o.config});return r.enabled&&(void 0===a.tokenUrl||void 0===a.webSocketUrl?console.warn(`${A} ckeditor_studio.premium.realtime_collaboration is enabled but token_url and/or web_socket_url is missing. Skipping real-time collaboration for this editor; the free feature set stays active.`):null===t.channelId?console.warn(`${A} ckeditor_studio.premium.realtime_collaboration is enabled but no collaboration channel id could be derived for this field (no open element context or no field name, for example in document editables). Skipping real-time collaboration for this editor. You can set an explicit editorConfig.collaboration.channelId per field to opt in.`):(n.plugins.push(l.RealTimeCollaborativeEditing),n.realtimeCollaborationActive=!0,n.config.sourceEditing={allowCollaborationFeatures:!0},d||null===t.presenceListContainer||void 0===t.presenceListContainer||(n.plugins.push(l.PresenceList),n.config.presenceList={container:t.presenceListContainer}))),null!==t.channelId&&(o.enabled||n.realtimeCollaborationActive)?n.config.collaboration={channelId:t.channelId}:o.enabled&&(n.config.collaboration={channelId:`pimcore-ai-${I()}`}),n},I=()=>"u">typeof crypto&&"function"==typeof crypto.randomUUID?crypto.randomUUID():Math.random().toString(36).slice(2)+Date.now().toString(36),R=(0,a.forwardRef)((e,t)=>{let{editorType:i="classic",defaultValue:o="",onTextChange:l,maxCharacters:d,editorConfig:c,placeholder:b="",readOnly:h=!1,fieldName:y,fieldTitle:k}=e,{t:v}=(0,r.useTranslation)(),w=(0,a.useRef)(null),x=(0,a.useRef)(null);(0,a.useImperativeHandle)(t,()=>({onDrop:e=>{let t=w.current;null!==t&&function(e,t){let i=t.data,o=i.id,r=i.fullPath,l=!e.model.document.selection.isCollapsed;if("asset"===t.type){if("image"===i.type&&!l){let t,l=600,n=!1;void 0!==i.width&&(r=(0,f.createImageThumbnailUrl)(o,{width:600,mimeType:"JPEG"}),i.width<600&&["jpg","jpeg","gif","png"].includes((t=i.fullPath.split("."))[t.length-1].toLowerCase())&&(r=i.fullPath,n=!0),i.width<600&&(l=i.width));let a=[`src="${O(r)}"`,'alt="asset_image"',`style="width:${(0,s.toCssDimension)(l)};"`,`pimcore_id="${O(String(o))}"`,'pimcore_type="asset"'];n&&a.push('pimcore_disable_thumbnail="true"'),M(e,`<img ${a.join(" ")}>`);return}H(e,r,o,"asset");return}"document"===i.elementType&&("page"===i.type||"hardlink"===i.type||"link"===i.type)?H(e,r,o,"document"):"object"===i.elementType?H(e,r,o,"object"):H(e,r,o)}(t,e)}}));let I=(0,a.useMemo)(_,[]),R=(0,a.useMemo)(()=>(e=>{let{ai:t,realtimeCollaboration:i}=e.premium;return(!!t.enabled||!!i.enabled)&&(!!e.hasLicenseKey||(console.warn(`${A} Premium features are enabled in ckeditor_studio config but no license key is configured (CKEDITOR_LICENSE_KEY / ckeditor_studio.license_key). Falling back to the free feature set.`),!1))})(I),[I]),E=(0,g.useOptionalElementContext)(),T=(0,a.useRef)(null),j=(0,a.useRef)(null),[L,P]=(0,a.useState)(R?null:$);(0,a.useEffect)(()=>{var e;if(!R)return;let t=function(e,t,i,o){let r=null;if(null!==t)r={type:String(t.elementType),id:t.id};else if(null!==e){var l;let t=null==(l=e.ownerDocument.defaultView)?void 0:l.pimcore_document_id;("number"==typeof t||"string"==typeof t)&&""!==String(t)&&(r={type:"document",id:t})}if(void 0!==i&&""!==i)return{element:r,field:{name:i,title:void 0!==o&&""!==o?o:U(i),kind:"field"}};let n=(null==e?void 0:e.closest('.pimcore_editable[id^="pimcore_editable_"]'))??null;if(null!==n){let e=n.id.slice(17),t=n.dataset.realName??n.dataset.name??e;return{element:r,field:{name:e,title:U(t),kind:"editable"}}}return{element:r,field:null}}(j.current,E,y,k),i=null==c||null==(e=c.collaboration)?void 0:e.channelId,o=null;"string"==typeof i&&""!==i?o=i:null!==t.element&&null!==t.field&&(o=`pimcore-${t.element.type}-${t.element.id}-${t.field.name}`);let r=!1,l=null;return S(I,{channelId:o,presenceListContainer:T.current,element:t.element,anchor:j.current,root:null!==t.field&&null!==t.element?{title:t.field.title,description:`Rich text ${t.field.kind} "${t.field.name}" of the Pimcore ${t.element.type.replace("-"," ")} with id ${t.element.id}.`}:null}).then(e=>{if(r){var t;null==(t=e.release)||t.call(e);return}l=e,P(e)}).catch(e=>{console.error("[ckeditor-studio-bundle] Loading ckeditor5-premium-features failed; falling back to the free feature set.",e),r||P($)}),()=>{var e;r=!0,null==l||null==(e=l.release)||e.call(l)}},[]);let D=(0,a.useMemo)(()=>{if(null===L)return null;let e="inline"===i,t=e?I.toolbar.filter(e=>"fullscreen"!==e):I.toolbar;return{licenseKey:I.licenseKey,plugins:[m.Essentials,m.Paragraph,m.Heading,m.Bold,m.Italic,m.Underline,m.Alignment,m.Link,m.List,m.Indent,m.BlockQuote,m.Table,m.TableToolbar,m.Image,m.ImageResize,m.SourceEditing,m.GeneralHtmlSupport,...e?[]:[m.Fullscreen],...L.plugins],toolbar:{items:0===L.toolbarItems.length?t:[...t,"|",...L.toolbarItems.filter(e=>!t.includes(e))],shouldNotGroupWhenFull:e},table:{contentToolbar:["tableColumn","tableRow","mergeTableCells"]},htmlSupport:{allow:[{name:/^.*$/,attributes:["pimcore_id","pimcore_type","pimcore_disable_thumbnail","id"],classes:!0,styles:!0}]},initialData:o,...""!==b?{placeholder:b}:{},...L.config,...c??{}}},[L]);(0,a.useEffect)(()=>{let e=w.current;null===e||(null==L?void 0:L.realtimeCollaborationActive)!==!0&&o!==x.current&&o!==e.getData()&&e.setData(o)},[o,L]);let K=e=>{let t;w.current=e,t=e.editing.view.document,e.listenTo(t,"dragover",(e,t)=>{let i=((e,t)=>{if(!p(e))return null;switch(t){case"copy":case"copyLink":return"copy";case"link":return"link";default:return"move"}})(t.dataTransfer.types,t.dataTransfer.effectAllowed);null!==i&&(t.dataTransfer.dropEffect=i)},{priority:"lowest"}),e.listenTo(t,"drop",(t,i)=>{let o=i.dropRange;if(!p(i.dataTransfer.types)||null==o)return;let r=e.editing.mapper.toModelRange(o);((e,t)=>{for(let i of e)if(!i.isCollapsed&&(i.containsPosition(t)||i.start.isEqual(t)||i.end.isEqual(t)))return!0;return!1})(e.model.document.selection.getRanges(),r.start)||e.model.change(e=>{e.setSelection(r)})},{priority:"high"}),function(e){var t;let i=null==(t=e.config.get("roots"))?void 0:t.main,o="string"==typeof(null==i?void 0:i.title)?i.title:null,r="string"==typeof(null==i?void 0:i.description)?i.description:null;if(null===o&&null===r)return;let l=e.model.document.getRoot();null!==l&&(l.getAttribute("$title")!==(o??void 0)||l.getAttribute("$description")!==(r??void 0))&&e.model.enqueueChange({isUndoable:!1},e=>{null!==o&&e.setAttribute("$title",o,l),null!==r&&e.setAttribute("$description",r,l)})}(e),B(e,e.getData())},z=(e,t)=>{let i=t.getData();x.current=i,null==l||l(i),B(t,i)};return(0,n.jsxs)(n.Fragment,{children:[R&&(0,n.jsx)("span",{hidden:!0,ref:j}),R&&I.premium.realtimeCollaboration.enabled&&(0,n.jsx)("div",{className:"ckeditor-presence-list",ref:T}),null!==D&&("inline"===i?(0,n.jsx)(u.CKEditor,{config:D,disabled:h,editor:m.InlineEditor,onChange:z,onReady:K}):(0,n.jsx)(u.CKEditor,{config:D,disabled:h,editor:m.ClassicEditor,onChange:z,onReady:K}))]});function B(e,t){let i=e.editing.view.getDomRoot();if(void 0===i)return;i.style.border="",i.setAttribute("title","");let o=t.replace(/<[^>]*>/g,"").length;"number"==typeof d&&0!==d&&o>d&&(i.style.border="1px solid red",i.setAttribute("title",v("maximum_length_is")+" "+String(d)))}function M(e,t){let i=e.data.processor.toView(t),o=e.data.toModel(i);e.model.insertContent(o)}function O(e){return e.replace(/&/g,"&amp;").replace(/"/g,"&quot;").replace(/</g,"&lt;").replace(/>/g,"&gt;")}function H(e,t,i,o){if(!e.model.document.selection.isCollapsed){let r=e.model,l={id:String(i),...void 0!==o?{type:o}:{}};r.change(i=>{for(let{range:o,value:n}of(e.execute("link",t),((e,t,i)=>{let o=[];for(let r of e)r.getAttribute("linkHref")===t&&o.push({item:r,value:C(r.getAttribute("htmlA"),i)});return o})(Array.from(r.document.selection.getRanges()).flatMap(e=>Array.from(e.getItems())),t,l).map(e=>{let{item:t,value:o}=e;return{range:i.createRangeOn(t),value:o}})))i.setAttribute("htmlA",n,o)});return}let r=void 0!==o?` pimcore_type="${O(o)}"`:"";M(e,`<a href="${O(t)}" pimcore_id="${O(String(i))}"${r}>${O(t)}</a>`)}});function U(e){let t=e.replace(/[_-]+/g," ").replace(/([a-z])([A-Z0-9])/g,"$1 $2").trim().toLowerCase();return t.charAt(0).toUpperCase()+t.slice(1)}R.displayName="Editor";var E=i(8972);let T=(0,a.forwardRef)((e,t)=>{let{value:i,onChange:o,disabled:r,width:l,height:u,maxCharacters:p,placeholder:m,editorConfig:f,context:g,...b}=e,h=(0,a.useRef)(null),{styles:y}=c(),v=_().sanitizer;(0,a.useEffect)(()=>{k(v)},[]);let w=function(e){let t=e.combinedFieldName;if("string"==typeof t&&""!==t)return t;let i=e.name;return Array.isArray(i)&&i.length>0?i.map(String).join("."):"string"==typeof i&&""!==i?i:void 0}(b);(0,a.useImperativeHandle)(t,()=>({onDrop:e=>{var t;null==(t=h.current)||t.onDrop(e)}}));let x=g===d.WysiwygContext.DOCUMENT,{editorType:C,...$}=f??{},A=x&&"inline"===C?"inline":"classic",S=(0,s.toCssDimension)(u),[I,U]=function(e){let t=(0,a.useRef)(null),[i,o]=(0,a.useState)(void 0);return(0,a.useLayoutEffect)(()=>{let i=t.current;if(!e||null===i)return void o(void 0);let r=function(e){let t=e.parentElement;for(;null!==t;){if(/(auto|scroll)/.test(getComputedStyle(t).overflowY))return t;t=t.parentElement}return null}(i),l=()=>{let e=Math.round(.7*window.innerHeight);if(null===r||0===r.clientHeight)return void o(e);let t=i.getBoundingClientRect().top-r.getBoundingClientRect().top+r.scrollTop;o(Math.max(320,Math.min(e,t<r.clientHeight?r.clientHeight-t-16:r.clientHeight-32)))};l();let n=new ResizeObserver(l);return null!==r&&n.observe(r),window.addEventListener("resize",l),()=>{n.disconnect(),window.removeEventListener("resize",l)}},[e]),[t,i]}(!x&&void 0===S);return(0,n.jsxs)("div",{className:["ckeditor-editor","inline"===A?y["editor-inline"]:x?y["editor-document"]:y.editor].join(" "),ref:I,style:{maxWidth:(0,s.toCssDimension)(l),maxHeight:x?void 0:S??U},children:[(0,n.jsx)(j,{report:v}),(0,n.jsx)(R,{defaultValue:i??"",editorConfig:$,editorType:A,fieldName:w,fieldTitle:"string"==typeof b.title?b.title:void 0,maxCharacters:p,onTextChange:e=>{null!=o&&o(e)},placeholder:m,readOnly:r,ref:h})]})});function j(e){let t,{report:i}=e,{styles:o}=c(),r=function(){try{return!0===(0,E.useUser)().isAdmin}catch{return!1}}(),l=0===(t=[...new Set(i.gaps.map(e=>e.feature))]).length?null:`Pimcore's HTML sanitizer removes content this editor writes when you save: ${t.join("; ")}.`;return r&&null!==l?(0,n.jsxs)("div",{className:o["sanitizer-notice"],role:"alert",children:[l," ",null!==i.docsUrl&&(0,n.jsx)("a",{href:i.docsUrl,rel:"noopener noreferrer",target:"_blank",children:"How to fix it"})," ","(visible to admins only; details: ",(0,n.jsx)("code",{children:"bin/console ckeditor-studio:doctor"}),")"]}):null}T.displayName="CKEditorEditor";let L={onInit:()=>{o.container.get(r.serviceIds["App/ComponentRegistry/ComponentRegistry"]).override({component:T,name:l.componentConfig.wysiwyg.editor.name})}};void 0!==(e=i.hmd(e)).hot&&e.hot.accept();let P={name:"ckeditor-studio-plugin",onInit:()=>{},onStartup:e=>{let{moduleSystem:t}=e;t.registerModule(L)}}}}]);