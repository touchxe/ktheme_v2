import { readFileSync } from "node:fs";
import { resolve } from "node:path";
import { describe, expect, it } from "vitest";

const projectRoot = resolve(__dirname, "..");
const themeRoot = resolve(projectRoot, "wp-content/themes/modu-theme");

function readThemeFile(path: string): string {
  return readFileSync(resolve(themeRoot, path), "utf8");
}

describe("page width setting", () => {
  it("registers a protected boolean page meta exposed to the block editor", () => {
    const functionsPhp = readThemeFile("functions.php");

    expect(functionsPhp).toContain("'_modu_full_width'");
    expect(functionsPhp).toMatch(/register_post_meta\(\s*'page'/);
    expect(functionsPhp).toMatch(/'type'\s*=>\s*'boolean'/);
    expect(functionsPhp).toMatch(/'show_in_rest'\s*=>\s*true/);
    expect(functionsPhp).toContain("current_user_can( 'edit_pages' )");
  });

  it("loads a page-only editor control that updates the registered meta", () => {
    const functionsPhp = readThemeFile("functions.php");
    const editorScript = readThemeFile("assets/js/page-layout-settings.js");

    expect(functionsPhp).toContain("modu-theme-page-layout-settings");
    expect(functionsPhp).toContain("get_current_screen");
    expect(editorScript).toContain("PluginDocumentSettingPanel");
    expect(editorScript).toContain("ToggleControl");
    expect(editorScript).toContain("_modu_full_width");
    expect(editorScript).toContain("editPost");
  });

  it("adds a body state class only for pages whose setting is enabled", () => {
    const functionsPhp = readThemeFile("functions.php");

    expect(functionsPhp).toMatch(/is_page\(\)/);
    expect(functionsPhp).toContain("get_queried_object_id()");
    expect(functionsPhp).toContain("'modu-page-width-full'");
  });

  it("removes the shell width limit only below the saved page state", () => {
    const styleCss = readThemeFile("style.css");

    expect(styleCss).toMatch(
      /\.modu-page-width-full\s+\.modu-page-shell\s*\{[^}]*width:\s*100%;[^}]*max-width:\s*none;[^}]*margin-inline:\s*0;/,
    );
    expect(styleCss).toMatch(
      /\.modu-page-shell\s*\{[^}]*width:\s*min\(var\(--modu-max\),\s*calc\(100%\s*-\s*48px\)\)/,
    );
  });

  it("removes WordPress constrained-layout limits from full-width page children", () => {
    const styleCss = readThemeFile("style.css");

    expect(styleCss).toMatch(
      /\.modu-page-width-full\s+\.modu-page-shell\.is-layout-constrained\s*>\s*:where\(:not\(\.alignleft\):not\(\.alignright\):not\(\.alignfull\)\)/,
    );
    expect(styleCss).toMatch(
      /\.modu-page-width-full\s+\.modu-page-shell\s+\.is-layout-constrained\s*>\s*:where\(:not\(\.alignleft\):not\(\.alignright\):not\(\.alignfull\)\)/,
    );
  });
});
