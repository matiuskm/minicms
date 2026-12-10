// Own domains pass SEO authority; keep in sync with HtmlSanitizer.
const OWN = ['zarvenio.id'];

export function externalRel(url: string): string {
    let host = '';
    try {
        host = new URL(url).hostname;
    } catch {
        // relative or malformed URL: no host, so it gets nofollow only if it is not relative; treated as external
    }
    return OWN.some((o) => host === o || host.endsWith(`.${o}`)) ? 'noopener noreferrer' : 'noopener noreferrer nofollow';
}
